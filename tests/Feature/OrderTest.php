<?php

use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
});

function orderPayload(array $listingIds): array
{
    return [
        'listing_ids' => $listingIds,
        'meetup_time_slot' => now('Asia/Phnom_Penh')->addDay()->format('Y-m-d\\TH:i'),
        'buyer_note' => 'I can meet after class.',
    ];
}

test('guest checkout redirects to login and signed in buyer can submit a reservation order', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();

    $this->get(route('checkout'))
        ->assertRedirect(route('login'));

    $buyer = User::factory()->create();
    $this->actingAs($buyer)
        ->get(route('checkout'))
        ->assertOk()
        ->assertSee('Request reservation')
        ->assertSee('Seller response window');

    $response = $this->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();

    $response->assertRedirect(route('orders.show', $order));
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'buyer_id' => $buyer->id,
        'seller_id' => $listing->user_id,
        'status' => 'pending_seller',
        'currency' => 'USD',
        'subtotal_minor' => $listing->price_minor,
        'meetup_spot' => $listing->pickup_spot,
    ]);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'listing_id' => $listing->id,
        'title_snapshot' => $listing->title,
        'unit_price_minor' => $listing->price_minor,
    ]);
    expect($listing->fresh()->status)->toBe('reserved')
        ->and($order->expires_at->isFuture())->toBeTrue();
});

test('checkout derives the meetup point from the listing and rejects invalid meetup times', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();

    $this->actingAs($buyer)
        ->post(route('orders.store'), array_merge(orderPayload([$listing->id]), [
            'meetup_spot' => 'Buyer supplied a different place',
        ]))
        ->assertRedirect();

    $order = Order::query()->firstOrFail();
    expect($order->meetup_spot)->toBe($listing->pickup_spot);

    $otherListing = Listing::query()->where('slug', 'lenovo-thinkpad-x1-carbon')->firstOrFail();
    $otherListing->update(['user_id' => $listing->user_id, 'currency' => $listing->currency]);
    $listing->update(['status' => 'available']);
    $this->post(route('orders.store'), orderPayload([$listing->id, $otherListing->id]))
        ->assertSessionHasErrors('listing_ids');

    $this->post(route('orders.store'), array_merge(orderPayload([$otherListing->id]), [
        'meetup_time_slot' => now('Asia/Phnom_Penh')->subMinute()->format('Y-m-d\\TH:i'),
    ]))->assertSessionHasErrors('meetup_time_slot');
});

test('a single order cannot combine listings with different seller pickup points', function () {
    $firstListing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $secondListing = Listing::query()->where('slug', 'lenovo-thinkpad-x1-carbon')->firstOrFail();
    $secondListing->update([
        'user_id' => $firstListing->user_id,
        'currency' => $firstListing->currency,
        'pickup_spot' => 'A different seller pickup point',
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('orders.store'), orderPayload([$firstListing->id, $secondListing->id]))
        ->assertSessionHasErrors('listing_ids');

    expect(Order::query()->count())->toBe(0)
        ->and($firstListing->fresh()->status)->toBe('available')
        ->and($secondListing->fresh()->status)->toBe('available');
});

test('buyer cannot order listings from multiple sellers or unavailable items', function () {
    $listings = Listing::query()->whereIn('slug', [
        'casio-fx-991ex-scientific',
        'lenovo-thinkpad-x1-carbon',
    ])->get();
    $buyer = User::factory()->create();

    $this->actingAs($buyer)
        ->post(route('orders.store'), orderPayload($listings->pluck('id')->all()))
        ->assertSessionHasErrors('listing_ids');

    $listing = $listings->firstOrFail();
    $listing->update(['status' => 'reserved']);

    $this->post(route('orders.store'), orderPayload([$listing->id]))
        ->assertSessionHasErrors('listing_ids');

    expect(Order::query()->count())->toBe(0);
});

test('buyer cannot submit mixed currency listings from the same seller', function () {
    $firstListing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $secondListing = Listing::query()->where('slug', 'lenovo-thinkpad-x1-carbon')->firstOrFail();
    $secondListing->update([
        'user_id' => $firstListing->user_id,
        'currency' => 'KHR',
    ]);
    $buyer = User::factory()->create();

    $this->actingAs($buyer)
        ->post(route('orders.store'), orderPayload([$firstListing->id, $secondListing->id]))
        ->assertSessionHasErrors('listing_ids');

    expect(Order::query()->count())->toBe(0);
});

test('seller can accept a reservation and either party can cancel to release it', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();

    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();

    $this->actingAs($listing->seller)
        ->patch(route('orders.accept', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe('accepted')
        ->and($order->fresh()->expires_at->isAfter(now()->addHours(47)))->toBeTrue();

    $this->actingAs($buyer)
        ->patch(route('orders.cancel', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe('cancelled')
        ->and($listing->fresh()->status)->toBe('available');
});

test('both parties must confirm handover before an accepted order completes and its listings are sold', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $seller = $listing->seller;

    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();
    $this->actingAs($seller)->patch(route('orders.accept', $order));

    $this->actingAs($buyer)
        ->patch(route('orders.confirm-handover', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe('accepted')
        ->and($order->fresh()->buyer_handover_confirmed_at)->not->toBeNull()
        ->and($order->fresh()->seller_handover_confirmed_at)->toBeNull()
        ->and($listing->fresh()->status)->toBe('reserved');

    $this->actingAs($seller)
        ->patch(route('orders.confirm-handover', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe('completed')
        ->and($order->fresh()->seller_handover_confirmed_at)->not->toBeNull()
        ->and($listing->fresh()->status)->toBe('sold');
});

test('a handover confirmation prevents cancelling and releasing the reservation', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();
    $this->actingAs($listing->seller)->patch(route('orders.accept', $order));
    $this->actingAs($buyer)->patch(route('orders.confirm-handover', $order));

    $this->actingAs($listing->seller)
        ->patch(route('orders.cancel', $order))
        ->assertSessionHasErrors('order');

    expect($order->fresh()->status)->toBe('accepted')
        ->and($listing->fresh()->status)->toBe('reserved');
});

test('reservation expiry keeps a listing reserved after either party records handover', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();
    $this->actingAs($listing->seller)->patch(route('orders.accept', $order));
    $this->actingAs($buyer)->patch(route('orders.confirm-handover', $order));
    $order->update(['expires_at' => now()->subMinute()]);

    $this->artisan('orders:expire-reservations')->assertSuccessful();

    expect($order->fresh()->status)->toBe('accepted')
        ->and($order->fresh()->expires_at)->toBeNull()
        ->and($listing->fresh()->status)->toBe('reserved');
});

test('expired reservation command releases pending listings', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();

    $this->travel(3)->hours();
    $this->artisan('orders:expire-reservations')->assertSuccessful();

    expect($order->fresh()->status)->toBe('expired')
        ->and($listing->fresh()->status)->toBe('available');
});

test('order details are visible only to the buyer or seller', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();

    $this->actingAs(User::factory()->create())
        ->get(route('orders.show', $order))
        ->assertNotFound();

    $this->actingAs($buyer)
        ->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee($order->order_number)
        ->assertSee('Payment has not been collected.');
});

test('my orders page lists orders for buyers and sellers only', function () {
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $this->actingAs($buyer)->post(route('orders.store'), orderPayload([$listing->id]));
    $order = Order::query()->firstOrFail();

    $this->actingAs($buyer)
        ->get(route('my.orders.index'))
        ->assertOk()
        ->assertSee($order->order_number)
        ->assertSee($listing->seller->name);

    $this->actingAs(User::factory()->create())
        ->get(route('my.orders.index'))
        ->assertOk()
        ->assertDontSee($order->order_number);
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
