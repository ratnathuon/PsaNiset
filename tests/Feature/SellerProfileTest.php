<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('seller can store a normalized public Telegram username', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('my.profile.update'), [
            'telegram_username' => '@campus_seller_123',
            'telegram_public' => '1',
        ])
        ->assertRedirect(route('my.profile.edit'));

    expect($user->fresh()->telegram_username)->toBe('campus_seller_123')
        ->and($user->fresh()->telegram_public)->toBeTrue();
});

test('seller can keep Telegram username private or clear it', function () {
    $user = User::factory()->create([
        'telegram_username' => 'campus_seller_123',
        'telegram_public' => true,
    ]);

    $this->actingAs($user)
        ->patch(route('my.profile.update'), ['telegram_username' => 'campus_seller_123'])
        ->assertRedirect(route('my.profile.edit'));

    expect($user->fresh()->telegram_public)->toBeFalse();

    $this->patch(route('my.profile.update'), ['telegram_username' => ''])
        ->assertRedirect(route('my.profile.edit'));

    expect($user->fresh()->telegram_username)->toBeNull()
        ->and($user->fresh()->telegram_public)->toBeFalse();
});

test('invalid Telegram username format is rejected', function () {
    $this->actingAs(User::factory()->create())
        ->patch(route('my.profile.update'), [
            'telegram_username' => '@not valid',
            'telegram_public' => '1',
        ])
        ->assertSessionHasErrors('telegram_username');
});

test('seller contact settings require sign in', function () {
    $this->get(route('my.profile.edit'))
        ->assertRedirect(route('login'));
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
