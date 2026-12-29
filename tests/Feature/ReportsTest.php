<?php

use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function makeReportsAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

test('guests cannot see report button or submit reports', function () {
    $listing = Listing::factory()->active()->create();

    $this->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertDontSee('Report this listing');

    $this->post(route('marketplace.report', $listing->slug), [
        'reason' => 'Suspicious item',
    ])->assertRedirect(route('login'));

    expect(Report::count())->toBe(0);
});

test('listing owners do not see report button and cannot report their own listing', function () {
    $seller = User::factory()->create();
    $listing = Listing::factory()->active()->create(['user_id' => $seller->id]);

    $this->actingAs($seller)
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertDontSee('Report this listing');

    $this->actingAs($seller)
        ->post(route('marketplace.report', $listing->slug), [
            'reason' => 'Testing self report',
        ])
        ->assertSessionHasErrors('report_reason');

    expect(Report::count())->toBe(0);
});

test('logged-in users can report a listing with a required reason and cannot submit duplicate open reports', function () {
    $reporter = User::factory()->create();
    $listing = Listing::factory()->active()->create();

    $this->actingAs($reporter)
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('Report this listing');

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listing->slug), ['reason' => ''])
        ->assertSessionHasErrors('reason');

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listing->slug), ['reason' => 'Looks like spam'])
        ->assertSessionHas('status');

    expect(Report::count())->toBe(1);

    $report = Report::first();
    expect($report->listing_id)->toBe($listing->id)
        ->and($report->reporter_id)->toBe($reporter->id)
        ->and($report->status)->toBe(Report::STATUS_OPEN)
        ->and($report->reason)->toBe('Looks like spam');

    $this->actingAs($reporter)
        ->get(route('marketplace.show', $listing->slug))
        ->assertOk()
        ->assertSee('You reported this listing');

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listing->slug), ['reason' => 'Second report'])
        ->assertSessionHasErrors('report_reason');

    expect(Report::count())->toBe(1);
});

test('report submissions are rate limited', function () {
    $reporter = User::factory()->create();
    $listings = Listing::factory()->count(6)->active()->create();

    foreach ($listings->take(5) as $listing) {
        $this->actingAs($reporter)
            ->post(route('marketplace.report', $listing->slug), ['reason' => 'Spam report'])
            ->assertRedirect();
    }

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $listings->last()->slug), ['reason' => 'Too many'])
        ->assertTooManyRequests();
});

test('reporting a sold or removed listing returns 404', function () {
    $reporter = User::factory()->create();
    $sold = Listing::factory()->sold()->create();
    $removed = Listing::factory()->removed()->create();

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $sold->slug), ['reason' => 'Test'])
        ->assertNotFound();

    $this->actingAs($reporter)
        ->post(route('marketplace.report', $removed->slug), ['reason' => 'Test'])
        ->assertNotFound();
});

test('report moderation fields cannot be mass assigned', function () {
    $admin = makeReportsAdmin();
    $listing = Listing::factory()->create();
    $reporter = User::factory()->create();

    $report = new Report([
        'reason' => 'Valid reason',
        'listing_id' => 999,
        'reporter_id' => 999,
        'status' => Report::STATUS_ACTIONED,
        'reviewed_by' => $admin->id,
        'reviewed_at' => now(),
        'resolution_note' => 'Fake note',
    ]);
    $report->listing_id = $listing->id;
    $report->reporter_id = $reporter->id;
    $report->status = Report::STATUS_OPEN;
    $report->save();

    $report->refresh();

    expect($report->reviewed_by)->toBeNull()
        ->and($report->reviewed_at)->toBeNull()
        ->and($report->resolution_note)->toBeNull();
});

test('guests and students cannot access admin reports queue', function () {
    $student = User::factory()->create();
    $report = Report::factory()->create();

    $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
    $this->patch(route('admin.reports.dismiss', $report))->assertRedirect(route('login'));
    $this->patch(route('admin.reports.remove-listing', $report))->assertRedirect(route('login'));

    $this->actingAs($student)->get(route('admin.reports.index'))->assertForbidden();
    $this->actingAs($student)->patch(route('admin.reports.dismiss', $report))->assertForbidden();
    $this->actingAs($student)->patch(route('admin.reports.remove-listing', $report))->assertForbidden();
});

test('admin dashboard links to reports queue and admin can dismiss an open report', function () {
    $admin = makeReportsAdmin();
    $listing = Listing::factory()->active()->create();
    $report = Report::factory()->create(['listing_id' => $listing->id]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('admin.reports.index'), false)
        ->assertSee('Review Reports');

    $this->actingAs($admin)
        ->patch(route('admin.reports.dismiss', $report), ['resolution_note' => 'No issue found'])
        ->assertSessionHas('status', 'Report has been dismissed.');

    $report->refresh();

    expect($report->status)->toBe(Report::STATUS_DISMISSED)
        ->and($report->reviewed_by)->toBe($admin->id)
        ->and($report->reviewed_at)->not->toBeNull()
        ->and($report->resolution_note)->toBe('No issue found')
        ->and($listing->fresh()->status)->toBe(Listing::STATUS_ACTIVE);

    $this->actingAs($admin)
        ->patch(route('admin.reports.dismiss', $report))
        ->assertSessionHas('status', 'This report has already been reviewed.');
});

test('removing a listing from either listings page or reports queue marks all open reports as actioned', function () {
    $admin = makeReportsAdmin();

    // Case 1: Removed from /admin/reports
    $listingFromReport = Listing::factory()->sold()->create();
    $reportA = Report::factory()->create(['listing_id' => $listingFromReport->id]);
    $reportB = Report::factory()->create(['listing_id' => $listingFromReport->id]);

    $this->actingAs($admin)
        ->patch(route('admin.reports.remove-listing', $reportA), ['reason' => 'Scam listing'])
        ->assertSessionHas('status');

    $listingFromReport->refresh();
    $reportA->refresh();
    $reportB->refresh();

    expect($listingFromReport->status)->toBe(Listing::STATUS_REMOVED)
        ->and($listingFromReport->previous_status)->toBe(Listing::STATUS_SOLD)
        ->and($listingFromReport->removed_reason)->toBe('Scam listing')
        ->and($listingFromReport->removed_by)->toBe($admin->id)
        ->and($listingFromReport->removed_at)->not->toBeNull()
        ->and($reportA->status)->toBe(Report::STATUS_ACTIONED)
        ->and($reportA->reviewed_by)->toBe($admin->id)
        ->and($reportA->reviewed_at)->not->toBeNull()
        ->and($reportB->status)->toBe(Report::STATUS_ACTIONED)
        ->and($reportB->reviewed_by)->toBe($admin->id)
        ->and($reportB->reviewed_at)->not->toBeNull();

    // Case 2: Removed from /admin/listings
    $listingFromAdminPage = Listing::factory()->active()->create();
    $reportC = Report::factory()->create(['listing_id' => $listingFromAdminPage->id]);
    $reportD = Report::factory()->create(['listing_id' => $listingFromAdminPage->id]);

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $listingFromAdminPage), ['reason' => 'Policy breach'])
        ->assertRedirect(route('admin.listings.show', $listingFromAdminPage));

    $reportC->refresh();
    $reportD->refresh();

    expect($listingFromAdminPage->fresh()->status)->toBe(Listing::STATUS_REMOVED)
        ->and($reportC->status)->toBe(Report::STATUS_ACTIONED)
        ->and($reportC->reviewed_by)->toBe($admin->id)
        ->and($reportC->reviewed_at)->not->toBeNull()
        ->and($reportD->status)->toBe(Report::STATUS_ACTIONED)
        ->and($reportD->reviewed_by)->toBe($admin->id)
        ->and($reportD->reviewed_at)->not->toBeNull();
});

test('admin can close an open report whose listing is already removed without changing listing removal details', function () {
    $originalAdmin = makeReportsAdmin();
    $reviewingAdmin = makeReportsAdmin();
    $originalRemovedAt = now()->subDay()->startOfSecond();

    $listing = Listing::factory()->create([
        'status' => Listing::STATUS_REMOVED,
        'previous_status' => Listing::STATUS_SOLD,
        'removed_reason' => 'Original removal reason',
        'removed_by' => $originalAdmin->id,
        'removed_at' => $originalRemovedAt,
    ]);

    $report = Report::factory()->create(['listing_id' => $listing->id]);

    $this->actingAs($reviewingAdmin)
        ->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('Close report (already removed)');

    $this->actingAs($reviewingAdmin)
        ->patch(route('admin.reports.remove-listing', $report))
        ->assertSessionHas('status', 'Report closed. The listing was already removed.');

    $listing->refresh();
    $report->refresh();

    expect($listing->status)->toBe(Listing::STATUS_REMOVED)
        ->and($listing->previous_status)->toBe(Listing::STATUS_SOLD)
        ->and($listing->removed_reason)->toBe('Original removal reason')
        ->and($listing->removed_by)->toBe($originalAdmin->id)
        ->and($listing->removed_at?->equalTo($originalRemovedAt))->toBeTrue()
        ->and($report->status)->toBe(Report::STATUS_ACTIONED)
        ->and($report->reviewed_by)->toBe($reviewingAdmin->id)
        ->and($report->reviewed_at)->not->toBeNull();
});
