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
        ->assertSee('Payment and handover')
        ->assertSee('Seller', false)
        ->assertSee('Dara Pich')
        ->assertSee('Safe campus meetup', false)
        ->assertSee('Recommended pickup: ITC Main Building Lobby')
        ->assertSee('Add to cart')
        ->assertSee('Buy now')
        ->assertSee('More from ITC &amp; nearby campuses', false);
});

test('unknown item slug returns 404', function () {
    $this->get(route('marketplace.show', 'non-existent-item'))
        ->assertStatus(404);
});

test('sold listing detail explains its status and removes purchase controls', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $listing->update(['status' => 'sold']);

    $this->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('Sold')
        ->assertSee('This listing is sold')
        ->assertDontSee('data-add-to-cart', false)
        ->assertDontSee('data-buy-now', false);

    $this->get(route('marketplace'))
        ->assertDontSee($listing->title);
});

test('public Telegram contact opens a real draft link and never claims the message was sent', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $listing->seller->update([
        'telegram_username' => 'campus_seller_123',
        'telegram_public' => true,
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('Contact on Telegram')
        ->assertSee('https://t.me/campus_seller_123?text=', false)
        ->assertSee('Copy listing link')
        ->assertSee('Review and send the message there.')
        ->assertDontSee('Message sent!');
});
