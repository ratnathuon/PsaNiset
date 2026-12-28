<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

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

test('checkout and meetup page renders buyer details, meetup spots, time slots, and order review', function () {
    $this->get(route('checkout'))
        ->assertStatus(200)
        ->assertSee('data-checkout-page', false)
        ->assertSee('Step 2 of 4')
        ->assertSee('Checkout &amp; Meetup', false)
        ->assertSee('1. Verified Student Buyer Details')
        ->assertSee('2. Campus Meetup Spot &amp; Time Slot', false)
        ->assertSee('RUPP Hun Sen Library Entrance')
        ->assertSee('ITC Main Gate Student Hub')
        ->assertSee('Today, 2:00 – 4:00 PM')
        ->assertSee('Order Review')
        ->assertSee('Continue to Payment')
        ->assertSee('Back to Cart');
});
