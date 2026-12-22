<?php

use Tests\TestCase;

uses(TestCase::class);

test('checkout page Continue to Payment links to payment page', function () {
    $this->get(route('checkout'))
        ->assertStatus(200)
        ->assertSee(route('checkout.payment'), false)
        ->assertSee('Continue to Payment');
});

test('payment page renders KHQR and Cash on Meetup methods and links to confirmation page', function () {
    $this->get(route('checkout.payment'))
        ->assertStatus(200)
        ->assertSee('data-payment-page', false)
        ->assertSee('Step 3 of 4')
        ->assertSee('Choose Payment Method')
        ->assertSee('Pay with KHQR (ABA / Bakong)')
        ->assertSee('Cash on Meetup')
        ->assertSee('KHQR')
        ->assertSee('Confirm KHQR Payment')
        ->assertSee(route('checkout.confirmed'), false);
});

test('confirmed page renders Step 4 order confirmation and campus pickup pass', function () {
    $this->get(route('checkout.confirmed'))
        ->assertStatus(200)
        ->assertSee('data-confirmed-page', false)
        ->assertSee('Step 4 of 4')
        ->assertSee('Order Confirmed!')
        ->assertSee('Campus Pickup Pass')
        ->assertSee('Continue Shopping')
        ->assertSee('Back to Home');
});
