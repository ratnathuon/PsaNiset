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

test('marketplace only shows active listings and hides sold and removed listings', function () {
    Listing::factory()->sold()->create([
        'title' => 'Sold Lab Coat',
        'slug' => 'sold-lab-coat',
    ]);

    Listing::factory()->removed()->create([
        'title' => 'Removed Desk Lamp',
        'slug' => 'removed-desk-lamp',
    ]);

    $this->get(route('marketplace'))
        ->assertOk()
        ->assertSee('Calculus Early Transcendentals')
        ->assertDontSee('Sold Lab Coat')
        ->assertDontSee('Removed Desk Lamp');
});

test('listing seeder is idempotent and sets status and user_id explicitly', function () {
    $this->seed(ListingSeeder::class);

    expect(Listing::count())->toBe(11)
        ->and(Listing::active()->count())->toBe(11)
        ->and(Listing::whereNull('user_id')->count())->toBe(0);
});
