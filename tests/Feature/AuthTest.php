<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('login screen renders successfully', function () {
    $this->get(route('login'))
        ->assertStatus(200)
        ->assertSee('Log in')
        ->assertSee('School email')
        ->assertSee('Password')
        ->assertSee('data-auth-character', false)
        ->assertSee('data-auth-bubble', false);
});

test('create account screen renders all required student fields', function () {
    $this->get(route('register'))
        ->assertStatus(200)
        ->assertSee('Create account')
        ->assertSee('First name')
        ->assertSee('Last name')
        ->assertSee('University')
        ->assertSee('School email')
        ->assertSee('Major')
        ->assertSee('data-auth-character', false)
        ->assertSee('data-auth-bubble', false);
});

test('registration requires first name, last name, university, school email, major, and password', function () {
    $this->post(route('register.store'), [])
        ->assertSessionHasErrors([
            'first_name',
            'last_name',
            'university',
            'email',
            'major',
            'password',
        ]);

    $this->assertGuest();
});

test('student can create an account with required university profile details', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'Sokha',
        'last_name' => 'Chan',
        'university' => 'Royal University of Phnom Penh (RUPP)',
        'email' => 'sokha.chan@rupp.edu.kh',
        'major' => 'Computer Science',
        'password' => 'PsaNisit2026!',
        'password_confirmation' => 'PsaNisit2026!',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();

    $user = User::where('email', 'sokha.chan@rupp.edu.kh')->first();

    expect($user)->not->toBeNull()
        ->and($user->first_name)->toBe('Sokha')
        ->and($user->last_name)->toBe('Chan')
        ->and($user->name)->toBe('Sokha Chan')
        ->and($user->university)->toBe('Royal University of Phnom Penh (RUPP)')
        ->and($user->major)->toBe('Computer Science');
});

test('student can log in with valid credentials and cannot log in with invalid password', function () {
    $user = User::factory()->create([
        'email' => 'dara@itc.edu.kh',
        'password' => 'SecretPass123!',
    ]);

    $this->post(route('login.store'), [
        'email' => 'dara@itc.edu.kh',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->post(route('login.store'), [
        'email' => 'dara@itc.edu.kh',
        'password' => 'SecretPass123!',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

test('authenticated student can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

test('authenticated navbar displays user initials pill and account dropdown menu', function () {
    $user = User::factory()->create([
        'first_name' => 'Sokha',
        'last_name' => 'Chan',
        'name' => 'Sokha Chan',
        'email' => 'sokha.chan@rupp.edu.kh',
    ]);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertStatus(200)
        ->assertSee('SC')
        ->assertSee('Sokha')
        ->assertSee('Sokha Chan')
        ->assertSee('sokha.chan@rupp.edu.kh')
        ->assertSee('My Account &amp; Listings', false)
        ->assertSee('Saved Items')
        ->assertSee('Messages')
        ->assertSee('+ Post New Item')
        ->assertSee('Log out')
        ->assertDontSee('role="menuitem">Create account', false);
});
