<?php

use App\Models\Listing;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

test('homepage Open Marketplace button links to marketplace page and cart is hidden', function () {
    $this->get(route('home'))
        ->assertStatus(200)
        ->assertSee(route('marketplace'), false)
        ->assertSee('Open Marketplace')
        ->assertDontSee('data-cart-toggle', false);
});

test('marketplace page hides Open Marketplace button, places cart before language button, and renders Add to cart', function () {
    $listingId = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->value('id');
    $response = $this->get(route('marketplace'));

    $response->assertStatus(200)
        ->assertSee('Browse campus listings')
        ->assertSee('Calculus Early Transcendentals')
        ->assertSee('Mini Desk Fan (USB)')
        ->assertDontSee('Open Marketplace')
        ->assertSee('data-cart-toggle', false)
        ->assertSee('max-h-[207px]', false)
        ->assertSee('Proceed to Checkout')
        ->assertSee('View Full Cart')
        ->assertSee('aria-controls="mobile-nav"', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertSee('w-[min(20rem,calc(100vw-2rem))]', false)
        ->assertSee('data-item-id="'.$listingId.'"', false)
        ->assertSee('Add to cart');

    $html = $response->getContent();

    expect(strpos($html, 'data-cart-toggle'))
        ->toBeLessThan(strpos($html, 'aria-label="Language"'));
});

test('marketplace filters listings by type, campus, and search query', function () {
    $this->get(route('marketplace', ['type' => 'free']))
        ->assertStatus(200)
        ->assertSee('Mini Desk Fan (USB)')
        ->assertDontSee('Lenovo ThinkPad X1 Carbon');

    $this->get(route('marketplace', ['campus' => 'ITC']))
        ->assertStatus(200)
        ->assertSee('Casio fx-991EX Scientific')
        ->assertDontSee('Denim jacket size L');

    $this->get(route('marketplace', ['q' => 'ThinkPad']))
        ->assertStatus(200)
        ->assertSee('Lenovo ThinkPad X1 Carbon')
        ->assertDontSee('Rice cooker 1L');

    $this->get(route('marketplace', ['sort' => 'price_asc']))
        ->assertStatus(200);

    $this->get(route('marketplace', ['sort' => 'price_desc']))
        ->assertStatus(200);
});

test('marketplace paginates results and keeps filters when moving between pages', function () {
    $template = Listing::query()->available()->firstOrFail();
    foreach (range(1, 25) as $index) {
        $copy = $template->replicate();
        $copy->slug = 'pagination-item-'.$index;
        $copy->title = 'Pagination Item '.$index;
        $copy->save();
    }

    $this->get(route('marketplace', ['q' => 'Pagination Item']))
        ->assertOk()
        ->assertSee('Pagination Item 25')
        ->assertSee('page=2', false)
        ->assertSee('q=Pagination', false);

    $this->get(route('marketplace', ['q' => 'Pagination Item', 'page' => 2]))
        ->assertOk()
        ->assertSee('Pagination Item 1')
        ->assertDontSee('Pagination Item 25');
});

test('seller can mark an available listing sold and it disappears from marketplace browse', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();

    $this->actingAs($listing->seller)
        ->patch(route('my.listings.sold', $listing))
        ->assertRedirect(route('my.listings.index'));

    expect($listing->fresh()->status)->toBe('sold');

    $this->get(route('marketplace'))
        ->assertDontSee($listing->title);
});
