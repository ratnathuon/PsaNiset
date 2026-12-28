<?php

use App\Models\Listing;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('homepage renders all PsaNisit marketplace sections and local assets exist', function () {
    $this->seed(ListingSeeder::class);

    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('PsaNisit')
        ->assertSee('Verify your student ID')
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

test('homepage hides sold and removed listings from market and free sections', function () {
    $this->seed(ListingSeeder::class);

    $removed = Listing::where('slug', 'calculus-early-transcendentals')->firstOrFail();
    $removed->status = Listing::STATUS_REMOVED;
    $removed->save();

    $removedFree = Listing::where('slug', 'mini-desk-fan-usb')->firstOrFail();
    $removedFree->status = Listing::STATUS_SOLD;
    $removedFree->save();

    $this->get('/')
        ->assertOk()
        ->assertDontSee('Calculus Early Transcendentals')
        ->assertDontSee('Mini Desk Fan (USB)')
        ->assertSee('Casio fx-991EX Scientific')
        ->assertSee('Foldable study table');
});
