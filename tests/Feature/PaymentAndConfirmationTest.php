<?php

use Tests\TestCase;

uses(TestCase::class);

test('legacy payment route no longer opens a fake payment flow', function () {
    $this->get(route('checkout'))
        ->assertRedirect(route('login'));

    $this->get(route('checkout.payment'))
        ->assertRedirect(route('checkout'));
});

test('legacy confirmation route does not claim a payment or order succeeded', function () {
    $this->get(route('checkout.confirmed'))
        ->assertRedirect(route('marketplace'));
});
