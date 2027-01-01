<?php

use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function createAdminModuleAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

test('only administrators can access the administration dashboard', function () {
    $student = User::factory()->create();

    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();

    $this->actingAs(createAdminModuleAdmin())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin Dashboard')
        ->assertSee(route('admin.dashboard'), false);
});

test('admin removal hides a listing and actions its open reports, and restore republishes it', function () {
    $admin = createAdminModuleAdmin();
    $listing = Listing::factory()->available()->create();
    $report = Report::factory()->create(['listing_id' => $listing->id]);

    $this->actingAs($admin)
        ->get(route('admin.listings.index'))
        ->assertOk()
        ->assertSee($listing->title);

    $this->actingAs($admin)
        ->get(route('admin.listings.show', $listing))
        ->assertOk()
        ->assertSee($listing->title);

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $listing), ['reason' => 'Policy violation'])
        ->assertRedirect(route('admin.listings.show', $listing));

    $listing->refresh();
    $report->refresh();

    expect($listing->status)->toBe(Listing::STATUS_REMOVED)
        ->and($listing->previous_status)->toBe(Listing::STATUS_ACTIVE)
        ->and($listing->removed_reason)->toBe('Policy violation')
        ->and($listing->removed_by)->toBe($admin->id)
        ->and($report->status)->toBe(Report::STATUS_ACTIONED);

    $this->actingAs($admin)
        ->get(route('admin.listings.show', $listing))
        ->assertOk()
        ->assertSee('This listing is removed');

    $this->get(route('marketplace.show', $listing->slug))->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('admin.listings.restore', $listing))
        ->assertRedirect(route('admin.listings.show', $listing));

    expect($listing->fresh()->status)->toBe(Listing::STATUS_ACTIVE);
    $this->get(route('marketplace.show', $listing->slug))->assertOk();
});

test('suspending a user prevents login and hides their published listings', function () {
    $seller = User::factory()->create();
    $listing = Listing::factory()->available()->create(['user_id' => $seller->id]);
    $seller->suspended_at = now();
    $seller->save();

    $this->post(route('login.store'), [
        'email' => $seller->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->get(route('marketplace'))->assertDontSee($listing->title);
    $this->get(route('marketplace.show', $listing->slug))->assertNotFound();
});

test('users can report available listings and administrators can dismiss reports', function () {
    $reporter = User::factory()->create();
    $listing = Listing::factory()->available()->create();

    $this->actingAs($reporter)
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('Report this listing');

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listing->slug), ['reason' => 'This looks misleading.'])
        ->assertSessionHas('status');

    $this->actingAs($reporter)
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('You reported this listing');

    $report = Report::query()->firstOrFail();

    expect($report->status)->toBe(Report::STATUS_OPEN)
        ->and($report->reporter_id)->toBe($reporter->id)
        ->and($report->listing_id)->toBe($listing->id);

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listing->slug), ['reason' => 'A duplicate report.'])
        ->assertSessionHasErrors('report_reason');

    $admin = createAdminModuleAdmin();
    $this->actingAs($admin)
        ->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('This looks misleading.');

    $this->actingAs($admin)
        ->patch(route('admin.reports.dismiss', $report), ['resolution_note' => 'Reviewed'])
        ->assertSessionHas('status', 'Report has been dismissed.');

    expect($report->fresh()->status)->toBe(Report::STATUS_DISMISSED)
        ->and($report->fresh()->reviewed_by)->toBe($admin->id)
        ->and($report->fresh()->resolution_note)->toBe('Reviewed');
});

test('admin listing edits keep sale prices in the current currency minor unit', function () {
    $admin = createAdminModuleAdmin();
    $listing = Listing::factory()->available()->create();

    $this->actingAs($admin)
        ->get(route('admin.listings.edit', $listing))
        ->assertOk()
        ->assertSee($listing->title);

    $this->actingAs($admin)
        ->put(route('admin.listings.update', $listing), [
            'title' => 'Updated Listing',
            'type' => 'sale',
            'price' => '0.99',
            'currency' => 'USD',
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'category' => 'books',
            'condition' => 'Good',
            'description' => 'Updated by an administrator.',
        ])
        ->assertRedirect(route('admin.listings.show', $listing));

    expect($listing->fresh()->price_minor)->toBe(99)
        ->and($listing->fresh()->currency)->toBe('USD');
});

test('administrators can suspend and reactivate accounts but not suspend themselves', function () {
    $admin = createAdminModuleAdmin();
    $student = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($student->email);

    $this->actingAs($admin)
        ->get(route('admin.users.show', $student))
        ->assertOk()
        ->assertSee($student->name);

    $this->actingAs($admin)
        ->patch(route('admin.users.suspend', $admin))
        ->assertSessionHasErrors('user');

    $this->actingAs($admin)
        ->patch(route('admin.users.suspend', $student))
        ->assertSessionHas('status');

    expect($student->fresh()->isSuspended())->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.users.reactivate', $student))
        ->assertSessionHas('status');

    expect($student->fresh()->isSuspended())->toBeFalse();
});
