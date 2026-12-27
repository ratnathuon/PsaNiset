<?php

use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

test('marketplace View Full Cart button links to full cart page', function () {
    $this->get(route('marketplace'))
        ->assertStatus(200)
        ->assertSee(route('cart'), false)
        ->assertSee('View Full Cart');
});

test('full shopping cart page renders checkout progress, cart section, nearby items, and order summary', function () {
    $this->get(route('cart'))
        ->assertStatus(200)
        ->assertSee('data-full-cart-page', false)
        ->assertSee('Continue Shopping')
        ->assertSee('Campus meetup')
        ->assertSee('Checkout &amp; Meetup', false)
        ->assertSee('Your Shopping Cart')
        ->assertSee('Add more from nearby campuses')
        ->assertSee('Order Summary')
        ->assertSee('PSANISITEDU')
        ->assertSee('Proceed to Checkout')
        ->assertSee('Confirm details before you meet');
});
