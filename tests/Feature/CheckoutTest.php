<?php

use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

test('marketplace and full cart Proceed to Checkout buttons link to checkout page', function () {
    $this->get(route('marketplace'))
        ->assertStatus(200)
        ->assertSee(route('checkout'), false)
        ->assertSee('Proceed to Checkout');

    $this->get(route('cart'))
        ->assertStatus(200)
        ->assertSee(route('checkout'), false)
        ->assertSee('Proceed to Checkout');
});

test('checkout requires sign in', function () {
    $this->get(route('checkout'))
        ->assertRedirect(route('login'));
});

test('checkout and meetup page renders account details, meetup choices, and server reservation form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('checkout'))
        ->assertStatus(200)
        ->assertSee('data-checkout-page', false)
        ->assertSee('Step 2 of 4')
        ->assertSee('Checkout &amp; Meetup', false)
        ->assertSee('1. Your Student Account')
        ->assertSee('2. Campus Meetup Spot &amp; Time Slot', false)
        ->assertSee('RUPP Hun Sen Library Entrance')
        ->assertSee('ITC Main Gate Student Hub')
        ->assertSee('Today, 2:00 – 4:00 PM')
        ->assertSee('Order Review')
        ->assertSee('Request reservation')
        ->assertSee('data-checkout-button-label', false)
        ->assertSee('aria-live="polite"', false)
        ->assertSee(route('orders.store'), false)
        ->assertSee('Back to Cart');
});
