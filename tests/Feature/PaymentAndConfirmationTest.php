<?php

use Tests\TestCase;

uses(TestCase::class);

test('legacy payment route no longer opens a fake payment flow', function () {
    $this->get(route('checkout'))
        ->assertRedirect(route('login'));

    $this->get('/payment')
        ->assertNotFound();
});

test('legacy confirmation route does not claim a payment or order succeeded', function () {
    $this->get('/confirmed')
        ->assertNotFound();
});
