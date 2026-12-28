<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('homepage navbar links to the how it works page', function () {
    $this->get(route('home'))
        ->assertStatus(200)
        ->assertSee(route('how-it-works'), false)
        ->assertSee('How it works');
});

test('how it works page renders all 6 alternating subject-tracking ribbon steps', function () {
    $this->get(route('how-it-works'))
        ->assertStatus(200)
        ->assertSee('data-rope-timeline', false)
        ->assertSee('data-rope-svg', false)
        ->assertSee('data-rope-fill', false)
        ->assertSee('data-rope-subject', false)
        ->assertSee('data-side="left"', false)
        ->assertSee('data-side="right"', false)
        ->assertSee('Step 01')
        ->assertSee('Verify your student ID')
        ->assertSee('Step 02')
        ->assertSee('Browse or list items')
        ->assertSee('Step 03')
        ->assertSee('Send a request')
        ->assertSee('Step 04')
        ->assertSee('Item reserved')
        ->assertSee('Step 05')
        ->assertSee('Meet up on campus')
        ->assertSee('Step 06')
        ->assertSee('Deal completed')
        ->assertSee('data-handover-scene', false)
        ->assertSee('data-handover-item', false)
        ->assertSee('data-rope-cta', false)
        ->assertSee('data-rope-cta-card', false)
        ->assertSee('data-cta-hammer', false)
        ->assertSee('data-cta-peg-left', false)
        ->assertSee('data-cta-peg-right', false)
        ->assertSee('Ready to make your first campus deal?');
});
