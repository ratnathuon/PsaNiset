<?php

use Tests\TestCase;

uses(TestCase::class);

test('homepage renders all PsaNisit marketplace sections and local assets exist', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('PsaNisit')
        ->assertSee('Verify your school email')
        ->assertSee('Shop by category')
        ->assertSee('On the campus market')
        ->assertSee('Discover free items')
        ->assertSee('How a deal works')
        ->assertSee('Trade smart')
        ->assertSee('Better than a Facebook group')
        ->assertSee('Questions, answered')
        ->assertSee("Got stuff you don't use?", false);

    preg_match_all('/images\/((?:logo\/)?[a-z0-9\-]+\.(?:jpg|png))/i', $response->getContent(), $matches);

    $images = array_unique($matches[1] ?? []);

    expect($images)->not->toBeEmpty();

    foreach ($images as $image) {
        expect(file_exists(public_path('images/'.$image)))->toBeTrue();
    }
});
