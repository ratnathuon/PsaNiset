<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('guests are redirected to login when accessing admin routes', function () {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));
});

test('students are forbidden from accessing admin routes', function () {
    $student = User::factory()->create();

    expect($student->fresh()->role)->toBe('student');

    $this->actingAs($student)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('admins can access the admin dashboard', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin Dashboard')
        ->assertSee('Module 4');
});

test('role cannot be mass assigned when creating a user', function () {
    $user = User::create([
        'first_name' => 'Test',
        'last_name' => 'Student',
        'name' => 'Test Student',
        'university' => 'Royal University of Phnom Penh (RUPP)',
        'email' => 'mass.assign@rupp.edu.kh',
        'major' => 'Computer Science',
        'password' => 'password',
        'role' => 'admin',
    ]);

    expect($user->fresh()->role)->toBe('student');
});

test('admin user seeder creates a local admin account idempotently', function () {
    $this->seed(AdminUserSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'admin@psanisit.edu.kh')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and(User::where('email', 'admin@psanisit.edu.kh')->count())->toBe(1);
});
