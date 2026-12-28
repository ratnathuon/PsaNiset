<?php

use App\Models\Listing;
use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

test('marketplace cards link to their item detail pages', function () {
    $this->get(route('marketplace'))
        ->assertStatus(200)
        ->assertSee(route('marketplace.show', 'casio-fx-991ex-scientific'), false);
});

test('item detail page renders gallery, specs, seller info, meetup safety, and related listings', function () {
    $this->get(route('marketplace.show', 'casio-fx-991ex-scientific'))
        ->assertStatus(200)
        ->assertSee('Back to Marketplace')
        ->assertSee('Casio fx-991EX Scientific')
        ->assertSee('About this item')
        ->assertSee('How payment is protected')
        ->assertSee('Verified student seller', false)
        ->assertSee('Dara Pich')
        ->assertSee('Safe campus meetup', false)
        ->assertSee('Recommended pickup: ITC Main Building Lobby')
        ->assertSee('Add to cart')
        ->assertSee('Buy now')
        ->assertSee('More from ITC &amp; nearby campuses', false);
});

test('real user listing hides unrecorded seller ratings, reviews, deals, and reply time', function () {
    $seller = User::factory()->create([
        'name' => 'Real Student',
        'first_name' => 'Real',
        'last_name' => 'Student',
    ]);

    $listing = Listing::factory()->active()->create([
        'user_id' => $seller->id,
        'title' => 'Real User Textbook',
        'slug' => 'real-user-textbook',
        'seller_meta' => null,
    ]);

    $this->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('Real Student')
        ->assertDontSee('reviews')
        ->assertDontSee('Campus deals')
        ->assertDontSee('Usually replies in');
});

test('sold and removed listings return 404 on their detail pages', function () {
    $sold = Listing::factory()->sold()->create(['slug' => 'sold-item-slug']);
    $removed = Listing::factory()->removed()->create(['slug' => 'removed-item-slug']);

    $this->get(route('marketplace.show', $sold->slug))->assertNotFound();
    $this->get(route('marketplace.show', $removed->slug))->assertNotFound();
});

test('unknown item slug returns 404', function () {
    $this->get(route('marketplace.show', 'non-existent-item'))
        ->assertStatus(404);
});
