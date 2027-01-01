<?php

use App\Models\Listing;
use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

function listingPayload(array $overrides = []): array
{
    return array_merge([
        'intent' => 'publish',
        'title' => 'Used biology textbook',
        'description' => 'Clean copy with light highlighting.',
        'type' => 'sale',
        'category' => 'books',
        'condition' => 'Good',
        'price' => '12.50',
        'currency' => 'USD',
        'campus_code' => 'RUPP',
        'pickup_spot' => 'Library entrance',
        'images' => [UploadedFile::fake()->image('book.jpg')],
    ], $overrides);
}

test('seller can create a listing and USD price is stored in cents', function () {
    Storage::fake('public');
    $seller = User::query()->where('email', 'sokha.chan@rupp.edu.kh')->firstOrFail();

    $this->actingAs($seller)
        ->post(route('my.listings.store'), listingPayload())
        ->assertRedirect(route('my.listings.index'));

    $listing = Listing::query()->where('title', 'Used biology textbook')->firstOrFail();
    expect($listing->user_id)->toBe($seller->id)
        ->and($listing->price_minor)->toBe(1250)
        ->and($listing->status)->toBe('available')
        ->and($listing->photos)->toHaveCount(1);
});

test('seller cannot edit or archive another sellers listing', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $otherSeller = User::query()->where('email', 'sokha.chan@rupp.edu.kh')->firstOrFail();

    $this->actingAs($otherSeller)
        ->get(route('my.listings.edit', $listing))
        ->assertForbidden();

    $this->actingAs($otherSeller)
        ->delete(route('my.listings.destroy', $listing))
        ->assertForbidden();

    expect($listing->fresh()->status)->toBe('available');
});

test('listing validation rejects a sale without a price and a missing required image', function () {
    $seller = User::query()->where('email', 'sokha.chan@rupp.edu.kh')->firstOrFail();

    $this->actingAs($seller)
        ->post(route('my.listings.store'), listingPayload(['price' => null, 'images' => []]))
        ->assertSessionHasErrors(['price', 'images']);

    expect(Listing::query()->where('title', 'Used biology textbook')->exists())->toBeFalse();
});

test('unverified seller can save a draft but cannot publish', function () {
    $this->app['env'] = 'production';
    $seller = User::query()->where('email', 'sokha.chan@rupp.edu.kh')->firstOrFail();
    $seller->forceFill(['student_verified_at' => null])->save();
    expect($seller->fresh()->canPublishListings())->toBeFalse();

    $publishResponse = $this->withoutMiddleware(PreventRequestForgery::class)
        ->actingAs($seller)
        ->post(route('my.listings.store'), listingPayload());

    expect($publishResponse->getStatusCode())->toBe(302)
        ->and(Listing::query()->where('title', 'Used biology textbook')->exists())->toBeFalse();

    $this->actingAs($seller)
        ->post(route('my.listings.store'), listingPayload(['intent' => 'draft']))
        ->assertRedirect(route('my.listings.index'));

    expect(Listing::query()->where('title', 'Used biology textbook')->value('status'))->toBe('draft');
});

test('seller listing page only shows that sellers own listings and delete preserves the record', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $seller = $listing->seller;
    $otherTitle = Listing::query()->where('slug', 'lenovo-thinkpad-x1-carbon')->value('title');

    $this->actingAs($seller)
        ->get(route('my.listings.index'))
        ->assertOk()
        ->assertSee($listing->title)
        ->assertSee('Delete')
        ->assertDontSee($otherTitle);

    $this->actingAs($seller)
        ->delete(route('my.listings.destroy', $listing))
        ->assertRedirect(route('my.listings.index'));

    expect($listing->fresh())->not->toBeNull()
        ->and($listing->fresh()->status)->toBe('archived');
});

test('empty deleted status filter explains where listings will appear and links back to all listings', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();

    $this->actingAs($listing->seller)
        ->get(route('my.listings.index', ['status' => 'archived']))
        ->assertOk()
        ->assertSee('No deleted listings')
        ->assertSee('View all listings')
        ->assertSee(route('my.listings.index'), false);
});
