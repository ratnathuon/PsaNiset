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

test('checkout shows signed in account details, a proposed date, and server reservation form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('checkout'))
        ->assertStatus(200)
        ->assertSee('data-checkout-page', false)
        ->assertSee('Step 2 of 4')
        ->assertSee('Checkout &amp; Meetup', false)
        ->assertSee('1. Your Student Account')
        ->assertSee('2. Campus Meetup Spot &amp; Time Slot', false)
        ->assertSee('data-checkout-pickup-summary', false)
        ->assertSee('type="datetime-local"', false)
        ->assertDontSee('+855 12 345 678')
        ->assertSee('Order Review')
        ->assertSee('Request reservation')
        ->assertSee('data-checkout-button-label', false)
        ->assertSee('aria-live="polite"', false)
        ->assertSee(route('orders.store'), false)
        ->assertSee('Back to Cart');
});

test('production checkout explains verification requirements and disables reservation until both checks pass', function () {
    $this->app->detectEnvironment(fn () => 'production');
    $buyer = User::factory()->unverified()->create(['student_verified_at' => null]);

    $this->actingAs($buyer)
        ->get(route('checkout'))
        ->assertOk()
        ->assertSee('Verify your school email first.')
        ->assertSee('Your student identity review has not been completed yet.')
        ->assertSee('disabled', false)
        ->assertSee('Verification required');
});
