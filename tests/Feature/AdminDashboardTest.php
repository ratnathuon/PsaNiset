<?php

use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function makeDashboardAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

test('guests and students cannot access the admin dashboard', function () {
    $student = User::factory()->create();

    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
});

test('admin dashboard shows live counts including hidden active listings from suspended sellers', function () {
    $admin = makeDashboardAdmin();
    $activeSeller = User::factory()->create();
    $suspendedSeller = User::factory()->create();
    $suspendedSeller->suspended_at = now();
    $suspendedSeller->save();

    $activeListing = Listing::factory()->active()->create(['user_id' => $activeSeller->id]);
    Listing::factory()->active()->create(['user_id' => $activeSeller->id]);
    Listing::factory()->active()->create(['user_id' => $suspendedSeller->id]);
    Listing::factory()->count(2)->sold()->create(['user_id' => $activeSeller->id]);
    Listing::factory()->removed()->create([
        'user_id' => $activeSeller->id,
        'removed_reason' => 'Spam',
        'removed_by' => $admin->id,
        'removed_at' => now(),
    ]);

    Report::factory()->count(2)->create([
        'listing_id' => $activeListing->id,
        'reporter_id' => $activeSeller->id,
        'status' => Report::STATUS_OPEN,
    ]);
    Report::factory()->dismissed()->create([
        'listing_id' => $activeListing->id,
        'reporter_id' => $activeSeller->id,
        'reviewed_by' => $admin->id,
    ]);
    Report::factory()->actioned()->create([
        'listing_id' => $activeListing->id,
        'reporter_id' => $activeSeller->id,
        'reviewed_by' => $admin->id,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk()
        ->assertSee('Admin Dashboard')
        ->assertSee('Manage Users')
        ->assertSee('Manage Listings')
        ->assertSee('Review Reports')
        ->assertSee('1 hidden (suspended seller)')
        ->assertDontSee('Total Orders')
        ->assertDontSee('Total Sales');

    $counts = $response->viewData('counts');

    expect($counts['total_users'])->toBe(3)
        ->and($counts['suspended_users'])->toBe(1)
        ->and($counts['active_listings'])->toBe(3)
        ->and($counts['hidden_active_listings'])->toBe(1)
        ->and($counts['sold_listings'])->toBe(2)
        ->and($counts['removed_listings'])->toBe(1)
        ->and($counts['open_reports'])->toBe(2);
});

test('admin dashboard displays recent sign-ups, listings, reports, and removals with admin links', function () {
    $admin = makeDashboardAdmin();
    $seller = User::factory()->create(['name' => 'Recent Seller User']);
    $reporter = User::factory()->create(['name' => 'Recent Reporter User']);

    $activeListing = Listing::factory()->active()->create([
        'user_id' => $seller->id,
        'title' => 'Recent Active Textbook',
    ]);

    $removedListing = Listing::factory()->removed()->create([
        'user_id' => $seller->id,
        'title' => 'Recently Removed Lamp',
        'removed_reason' => 'Counterfeit item',
        'removed_by' => $admin->id,
        'removed_at' => now(),
    ]);

    $report = Report::factory()->create([
        'listing_id' => $activeListing->id,
        'reporter_id' => $reporter->id,
        'reason' => 'Misleading description',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Recent Sign-ups')
        ->assertSee('Recent Seller User')
        ->assertSee(route('admin.users.show', $seller), false)
        ->assertSee('Recent Listings')
        ->assertSee('Recent Active Textbook')
        ->assertSee(route('admin.listings.show', $activeListing), false)
        ->assertSee('Recent Reports')
        ->assertSee('Misleading description')
        ->assertSee(route('admin.users.show', $reporter), false)
        ->assertSee('Recent Removals')
        ->assertSee('Recently Removed Lamp')
        ->assertSee('Counterfeit item')
        ->assertSee(route('admin.listings.show', $removedListing), false);
});

test('admin dashboard shows empty states when there are no listings, reports, or removals', function () {
    $admin = makeDashboardAdmin();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('0 hidden (suspended seller)')
        ->assertSee('No listings yet.')
        ->assertSee('No reports yet.')
        ->assertSee('No removed listings yet.');
});
