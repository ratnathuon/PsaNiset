<?php

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function makeAdmin(array $attributes = []): User
{
    $admin = User::factory()->create($attributes);
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

test('guests and students cannot access admin user management routes', function () {
    $student = User::factory()->create();
    $target = User::factory()->create();

    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    $this->get(route('admin.users.show', $target))->assertRedirect(route('login'));
    $this->patch(route('admin.users.suspend', $target))->assertRedirect(route('login'));
    $this->patch(route('admin.users.reactivate', $target))->assertRedirect(route('login'));

    $this->actingAs($student)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($student)->get(route('admin.users.show', $target))->assertForbidden();
    $this->actingAs($student)->patch(route('admin.users.suspend', $target))->assertForbidden();
    $this->actingAs($student)->patch(route('admin.users.reactivate', $target))->assertForbidden();
});

test('admin dashboard links to the users management page', function () {
    $admin = makeAdmin();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('admin.users.index'), false)
        ->assertSee('Manage Users');
});

test('admin users page is paginated', function () {
    $admin = makeAdmin(['name' => 'Admin Boss']);
    User::factory()->count(18)->create();

    $page1 = $this->actingAs($admin)->get(route('admin.users.index'));
    $page1->assertOk();
    expect($page1->viewData('users')->count())->toBe(15)
        ->and($page1->viewData('users')->total())->toBe(19);

    $page2 = $this->actingAs($admin)->get(route('admin.users.index', ['page' => 2]));
    $page2->assertOk();
    expect($page2->viewData('users')->count())->toBe(4);
});

test('admin users search is grouped so active and suspended filter still applies', function () {
    $admin = makeAdmin(['name' => 'Admin Boss', 'email' => 'boss@psanisit.edu.kh']);

    $activeMatch = User::factory()->create([
        'name' => 'Sokha Rupp Active',
        'email' => 'sokha.active@rupp.edu.kh',
    ]);

    $suspendedMatch = User::factory()->create([
        'name' => 'Sokha Rupp Suspended',
        'email' => 'sokha.suspended@rupp.edu.kh',
    ]);
    $suspendedMatch->suspended_at = now();
    $suspendedMatch->save();

    User::factory()->create([
        'name' => 'Dara Itc Other',
        'email' => 'dara.other@itc.edu.kh',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.users.index', ['q' => 'sokha', 'status' => 'active']))
        ->assertOk()
        ->assertSee($activeMatch->name)
        ->assertDontSee($suspendedMatch->name)
        ->assertDontSee('Dara Itc Other');

    $this->actingAs($admin)
        ->get(route('admin.users.index', ['q' => 'sokha', 'status' => 'suspended']))
        ->assertOk()
        ->assertSee($suspendedMatch->name)
        ->assertDontSee($activeMatch->name)
        ->assertDontSee('Dara Itc Other');
});

test('user detail page shows verified badge only when email_verified_at is set', function () {
    $admin = makeAdmin();
    $verifiedUser = User::factory()->create(['email_verified_at' => now()]);
    $unverifiedUser = User::factory()->unverified()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.show', $verifiedUser))
        ->assertOk()
        ->assertSee($verifiedUser->name)
        ->assertSee('<span>Verified</span>', false);

    $this->actingAs($admin)
        ->get(route('admin.users.show', $unverifiedUser))
        ->assertOk()
        ->assertSee($unverifiedUser->name)
        ->assertSee('Unverified')
        ->assertDontSee('<span>Verified</span>', false);
});

test('admin can suspend and reactivate a user and cannot suspend themselves', function () {
    $admin = makeAdmin();
    $student = User::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.suspend', $admin))
        ->assertSessionHasErrors('user');

    expect($admin->fresh()->isSuspended())->toBeFalse();

    $this->actingAs($admin)
        ->patch(route('admin.users.suspend', $student))
        ->assertSessionHas('status');

    expect($student->fresh()->isSuspended())->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.users.reactivate', $student))
        ->assertSessionHas('status');

    expect($student->fresh()->isSuspended())->toBeFalse();
});

test('suspended_at cannot be mass assigned when creating a user', function () {
    $user = User::create([
        'first_name' => 'Mass',
        'last_name' => 'Assign',
        'name' => 'Mass Assign',
        'university' => 'Royal University of Phnom Penh (RUPP)',
        'email' => 'mass.suspend@rupp.edu.kh',
        'major' => 'Computer Science',
        'password' => 'password',
        'suspended_at' => now(),
    ]);

    expect($user->fresh()->suspended_at)->toBeNull();
});

test('suspended user cannot log in and loses existing session on next request', function () {
    $student = User::factory()->create([
        'email' => 'blocked@rupp.edu.kh',
        'password' => 'SecretPass123!',
    ]);
    $student->suspended_at = now();
    $student->save();

    $this->post(route('login.store'), [
        'email' => 'blocked@rupp.edu.kh',
        'password' => 'SecretPass123!',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($student)
        ->get(route('home'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();

    $student->suspended_at = null;
    $student->save();

    $this->post(route('login.store'), [
        'email' => 'blocked@rupp.edu.kh',
        'password' => 'SecretPass123!',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($student);
});

test('suspended users listings are hidden without changing status and reappear after reactivation', function () {
    $admin = makeAdmin();
    $seller = User::factory()->create();
    $listing = Listing::factory()->active()->create([
        'user_id' => $seller->id,
        'title' => 'Seller Active Textbook',
        'slug' => 'seller-active-textbook',
        'type' => 'sale',
    ]);
    $freeListing = Listing::factory()->active()->create([
        'user_id' => $seller->id,
        'title' => 'Seller Free Lamp',
        'slug' => 'seller-free-lamp',
        'type' => 'free',
        'price' => 'Free',
        'price_numeric' => 0,
        'badge' => 'Free',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Seller Active Textbook')
        ->assertSee('Seller Free Lamp');

    $this->get(route('marketplace'))
        ->assertOk()
        ->assertSee('Seller Active Textbook');

    $this->get(route('marketplace.show', $listing->slug))
        ->assertOk();

    $this->actingAs($admin)
        ->patch(route('admin.users.suspend', $seller));

    expect($listing->fresh()->status)->toBe(Listing::STATUS_ACTIVE)
        ->and($freeListing->fresh()->status)->toBe(Listing::STATUS_ACTIVE);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Seller Active Textbook')
        ->assertDontSee('Seller Free Lamp');

    $this->get(route('marketplace'))
        ->assertOk()
        ->assertDontSee('Seller Active Textbook')
        ->assertDontSee('Seller Free Lamp');

    $this->get(route('marketplace.show', $listing->slug))
        ->assertNotFound();

    $this->get(route('marketplace.show', $freeListing->slug))
        ->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('admin.users.reactivate', $seller));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Seller Active Textbook')
        ->assertSee('Seller Free Lamp');

    $this->get(route('marketplace'))
        ->assertOk()
        ->assertSee('Seller Active Textbook');

    $this->get(route('marketplace.show', $listing->slug))
        ->assertOk();
});
