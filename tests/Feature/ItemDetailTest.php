<?php

use Tests\TestCase;

uses(TestCase::class);

test('marketplace cards link to their item detail pages', function () {
    $this->get(route('marketplace'))
        ->assertStatus(200)
        ->assertSee(route('marketplace.show', 'casio-fx-991ex-scientific'), false);
});

test('item detail page renders gallery, specs, seller info, meetup safety, and related listings', function () {
    $this->get(route('marketplace.show', 'casio-fx-991ex-scientific'))
        ->assertStatus(200)
        ->assertSee('Back to Marketplace')
        ->assertSee('Casio fx-991EX Scientific')
        ->assertSee('About this item')
        ->assertSee('How payment is protected')
        ->assertSee('Verified student seller', false)
        ->assertSee('Dara Pich')
        ->assertSee('Safe campus meetup', false)
        ->assertSee('Recommended pickup: ITC Main Building Lobby')
        ->assertSee('Add to cart')
        ->assertSee('Buy now')
        ->assertSee('More from ITC &amp; nearby campuses', false);
});

test('unknown item slug returns 404', function () {
    $this->get(route('marketplace.show', 'non-existent-item'))
        ->assertStatus(404);
});
