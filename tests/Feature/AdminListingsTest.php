<?php

use App\Models\Listing;
use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function makeListingAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

test('guests and students cannot access admin listings routes', function () {
    $student = User::factory()->create();
    $listing = Listing::factory()->create();

    $this->get(route('admin.listings.index'))->assertRedirect(route('login'));
    $this->get(route('admin.listings.show', $listing))->assertRedirect(route('login'));
    $this->get(route('admin.listings.edit', $listing))->assertRedirect(route('login'));
    $this->put(route('admin.listings.update', $listing), [])->assertRedirect(route('login'));
    $this->patch(route('admin.listings.remove', $listing), [])->assertRedirect(route('login'));
    $this->patch(route('admin.listings.restore', $listing))->assertRedirect(route('login'));

    $this->actingAs($student)->get(route('admin.listings.index'))->assertForbidden();
    $this->actingAs($student)->get(route('admin.listings.show', $listing))->assertForbidden();
    $this->actingAs($student)->get(route('admin.listings.edit', $listing))->assertForbidden();
    $this->actingAs($student)->put(route('admin.listings.update', $listing), [])->assertForbidden();
    $this->actingAs($student)->patch(route('admin.listings.remove', $listing), [])->assertForbidden();
    $this->actingAs($student)->patch(route('admin.listings.restore', $listing))->assertForbidden();
});

test('admin dashboard links to the listings management page', function () {
    $admin = makeListingAdmin();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('admin.listings.index'), false)
        ->assertSee('Manage Listings');
});

test('admin listings page shows all listings including removed and suspended users listings', function () {
    $admin = makeListingAdmin();

    $activeListing = Listing::factory()->active()->create(['title' => 'Active Book']);
    $soldListing = Listing::factory()->sold()->create(['title' => 'Sold Calculator']);
    $removedListing = Listing::factory()->removed()->create(['title' => 'Removed Desk Fan']);

    $suspendedSeller = User::factory()->create();
    $suspendedSeller->suspended_at = now();
    $suspendedSeller->save();
    $suspendedListing = Listing::factory()->active()->create([
        'user_id' => $suspendedSeller->id,
        'title' => 'Suspended Seller Lamp',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.listings.index'))
        ->assertOk()
        ->assertSee($activeListing->title)
        ->assertSee($soldListing->title)
        ->assertSee($removedListing->title)
        ->assertSee($suspendedListing->title)
        ->assertSee('Suspended');

    $this->actingAs($admin)
        ->get(route('admin.listings.show', $removedListing))
        ->assertOk()
        ->assertSee($removedListing->title);

    $this->actingAs($admin)
        ->get(route('admin.listings.show', $suspendedListing))
        ->assertOk()
        ->assertSee($suspendedListing->title)
        ->assertSee('Suspended');
});

test('admin listings search is grouped with status and category filters', function () {
    $admin = makeListingAdmin();

    $match = Listing::factory()->removed()->create([
        'title' => 'Calculus Notes Book',
        'category' => 'books',
    ]);
    $wrongStatus = Listing::factory()->active()->create([
        'title' => 'Calculus Active Book',
        'category' => 'books',
    ]);
    $wrongCategory = Listing::factory()->removed()->create([
        'title' => 'Calculus Electronic Device',
        'category' => 'electronics',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.listings.index', [
            'q' => 'calculus',
            'status' => 'removed',
            'category' => 'books',
        ]))
        ->assertOk()
        ->assertSee($match->title)
        ->assertDontSee($wrongStatus->title)
        ->assertDontSee($wrongCategory->title);
});

test('admin can edit a listing and price, price_numeric, and type must stay consistent', function () {
    $admin = makeListingAdmin();
    $listing = Listing::factory()->active()->create([
        'title' => 'Old Title',
        'type' => 'sale',
        'badge' => 'Sale',
        'price' => '$10',
        'price_numeric' => 10,
        'category' => 'books',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.listings.edit', $listing))
        ->assertOk()
        ->assertDontSee('name="badge"', false);

    $this->actingAs($admin)
        ->put(route('admin.listings.update', $listing), [
            'title' => 'Contradicting Sale',
            'type' => 'sale',
            'price' => 'Free',
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'category' => 'books',
            'condition' => 'Good',
        ])
        ->assertSessionHasErrors('price');

    $this->actingAs($admin)
        ->put(route('admin.listings.update', $listing), [
            'title' => 'Contradicting Free',
            'type' => 'free',
            'price' => '$12',
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'category' => 'freebies',
            'condition' => 'Good',
        ])
        ->assertSessionHasErrors('price');

    $this->actingAs($admin)
        ->put(route('admin.listings.update', $listing), [
            'title' => 'Updated Textbook',
            'type' => 'sale',
            'badge' => 'Free',
            'price' => '25',
            'price_numeric' => 999,
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'category' => 'books',
            'condition' => 'Like new',
            'description' => 'Updated by admin',
        ])
        ->assertRedirect(route('admin.listings.show', $listing));

    $listing->refresh();

    expect($listing->title)->toBe('Updated Textbook')
        ->and($listing->badge)->toBe('Sale')
        ->and($listing->price)->toBe('$25')
        ->and($listing->price_numeric)->toBe(25);
});

test('removing records metadata and restoring returns a listing to its previous status', function () {
    $admin = makeListingAdmin();

    $activeListing = Listing::factory()->active()->create(['slug' => 'admin-mod-active']);
    $soldListing = Listing::factory()->sold()->create(['slug' => 'admin-mod-sold']);

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $activeListing), ['reason' => ''])
        ->assertSessionHasErrors('reason');

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $activeListing), ['reason' => 'Spam post'])
        ->assertRedirect(route('admin.listings.show', $activeListing));

    $activeListing->refresh();

    expect($activeListing->status)->toBe(Listing::STATUS_REMOVED)
        ->and($activeListing->previous_status)->toBe(Listing::STATUS_ACTIVE)
        ->and($activeListing->removed_reason)->toBe('Spam post')
        ->and($activeListing->removed_by)->toBe($admin->id)
        ->and($activeListing->removed_at)->not->toBeNull();

    $this->get(route('marketplace.show', $activeListing->slug))->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $soldListing), ['reason' => 'Duplicate sold item'])
        ->assertRedirect(route('admin.listings.show', $soldListing));

    $soldListing->refresh();
    expect($soldListing->status)->toBe(Listing::STATUS_REMOVED)
        ->and($soldListing->previous_status)->toBe(Listing::STATUS_SOLD);

    $this->actingAs($admin)
        ->patch(route('admin.listings.restore', $soldListing))
        ->assertRedirect(route('admin.listings.show', $soldListing));

    $soldListing->refresh();
    expect($soldListing->status)->toBe(Listing::STATUS_SOLD)
        ->and($soldListing->previous_status)->toBeNull()
        ->and($soldListing->removed_reason)->toBeNull()
        ->and($soldListing->removed_by)->toBeNull()
        ->and($soldListing->removed_at)->toBeNull();

    $this->get(route('marketplace.show', $soldListing->slug))->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('admin.listings.restore', $activeListing))
        ->assertRedirect(route('admin.listings.show', $activeListing));

    expect($activeListing->fresh()->status)->toBe(Listing::STATUS_ACTIVE);
    $this->get(route('marketplace.show', $activeListing->slug))->assertOk();
});

test('removing an already removed listing or restoring a non-removed listing changes nothing and shows a message', function () {
    $admin = makeListingAdmin();
    $otherAdmin = makeListingAdmin();
    $listing = Listing::factory()->active()->create();

    $this->actingAs($admin)
        ->patch(route('admin.listings.restore', $listing))
        ->assertSessionHas('status', 'This listing is not removed.');

    expect($listing->fresh()->status)->toBe(Listing::STATUS_ACTIVE);

    $this->actingAs($admin)
        ->patch(route('admin.listings.remove', $listing), ['reason' => 'Initial reason'])
        ->assertSessionHas('status');

    $originalRemovedAt = $listing->fresh()->removed_at;

    $this->actingAs($otherAdmin)
        ->patch(route('admin.listings.remove', $listing), ['reason' => 'Second attempt'])
        ->assertSessionHas('status', 'This listing is already removed.');

    $listing->refresh();

    expect($listing->removed_reason)->toBe('Initial reason')
        ->and($listing->removed_by)->toBe($admin->id)
        ->and($listing->removed_at?->equalTo($originalRemovedAt))->toBeTrue();
});

test('re-running ListingSeeder does not restore removed listings or overwrite admin edits', function () {
    $this->seed(ListingSeeder::class);
    $admin = makeListingAdmin();

    $edited = Listing::where('slug', 'calculus-early-transcendentals')->firstOrFail();
    $edited->title = 'Admin Edited Calculus';
    $edited->price = '$12';
    $edited->price_numeric = 12;
    $edited->save();

    $removed = Listing::where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $removed->previous_status = Listing::STATUS_ACTIVE;
    $removed->status = Listing::STATUS_REMOVED;
    $removed->removed_reason = 'Policy violation';
    $removed->removed_by = $admin->id;
    $removed->removed_at = now();
    $removed->save();

    $this->seed(ListingSeeder::class);

    $edited->refresh();
    $removed->refresh();

    expect($edited->title)->toBe('Admin Edited Calculus')
        ->and($edited->price)->toBe('$12')
        ->and($edited->price_numeric)->toBe(12)
        ->and($removed->status)->toBe(Listing::STATUS_REMOVED)
        ->and($removed->removed_reason)->toBe('Policy violation');
});

test('moderation fields cannot be mass assigned on listing create', function () {
    $seller = User::factory()->create();
    $admin = makeListingAdmin();

    $listing = new Listing([
        'listing_id' => '#PSN-9999',
        'slug' => 'mass-assign-test',
        'title' => 'Mass Assign Test',
        'price' => '$10',
        'price_numeric' => 10,
        'badge' => 'Sale',
        'type' => 'sale',
        'campus' => 'RUPP Campus',
        'campus_code' => 'RUPP',
        'category' => 'books',
        'condition' => 'Good',
        'image_path' => 'images/item-calculus.jpg',
        'previous_status' => 'sold',
        'removed_reason' => 'Fake reason',
        'removed_by' => $admin->id,
        'removed_at' => now(),
    ]);
    $listing->user_id = $seller->id;
    $listing->status = Listing::STATUS_ACTIVE;
    $listing->save();

    $listing->refresh();

    expect($listing->previous_status)->toBeNull()
        ->and($listing->removed_reason)->toBeNull()
        ->and($listing->removed_by)->toBeNull()
        ->and($listing->removed_at)->toBeNull();
});
