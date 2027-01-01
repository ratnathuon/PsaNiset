<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Listing;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * List orders involving the signed-in buyer or seller.
     */
    public function index(): View
    {
        $orders = Order::query()
            ->with(['buyer', 'seller', 'items'])
            ->where(fn ($query) => $query
                ->where('buyer_id', auth()->id())
                ->orWhere('seller_id', auth()->id()))
            ->latest()
            ->paginate(12);

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Create a one-seller order and reserve its listings atomically.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $buyer = $request->user();

        if (! $buyer->canContactSellers()) {
            throw ValidationException::withMessages([
                'verification' => 'Verify your school email and student account before placing an order.',
            ]);
        }

        $data = $request->validated();
        $listingIds = collect($data['listing_ids'])->map(fn ($id): int => (int) $id)->unique()->sort()->values();

        $order = DB::transaction(function () use ($buyer, $data, $listingIds): Order {
            /** @var Collection<int, Listing> $listings */
            $listings = Listing::query()
                ->whereIn('id', $listingIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($listings->count() !== $listingIds->count() || $listings->contains(fn (Listing $listing): bool => $listing->status !== 'available')) {
                throw ValidationException::withMessages([
                    'listing_ids' => 'One or more items are no longer available. Refresh your cart and try again.',
                ]);
            }

            if ($listings->contains(fn (Listing $listing): bool => $listing->user_id === $buyer->getKey())) {
                throw ValidationException::withMessages([
                    'listing_ids' => 'You cannot place an order for your own listing.',
                ]);
            }

            $sellerIds = $listings->pluck('user_id')->unique();
            $currencies = $listings->pluck('currency')->unique();

            if ($sellerIds->count() !== 1 || $currencies->count() !== 1) {
                throw ValidationException::withMessages([
                    'listing_ids' => 'Check out items from one seller and one currency at a time.',
                ]);
            }

            $pickupPoints = $listings->map(fn (Listing $listing): string => trim((string) (
                $listing->pickup_spot ?: $listing->pickup_campus ?: $listing->campus
            )))->unique();

            if ($pickupPoints->count() !== 1 || $pickupPoints->first() === '') {
                throw ValidationException::withMessages([
                    'listing_ids' => 'Check out items that share the same seller pickup point. Place separate requests for other pickup points.',
                ]);
            }

            $sellerId = (int) $sellerIds->first();
            $currency = (string) $currencies->first();
            $subtotalMinor = (int) $listings->sum(fn (Listing $listing): int => $listing->price_minor ?? 0);

            $order = Order::query()->create([
                'order_number' => 'PSN-'.Str::upper(Str::random(12)),
                'buyer_id' => $buyer->getKey(),
                'seller_id' => $sellerId,
                'status' => 'pending_seller',
                'currency' => $currency,
                'subtotal_minor' => $subtotalMinor,
                'meetup_spot' => (string) $pickupPoints->first(),
                'meetup_time_slot' => CarbonImmutable::createFromFormat(
                    '!Y-m-d\\TH:i',
                    $data['meetup_time_slot'],
                    'Asia/Phnom_Penh',
                )->format('D, d M Y, g:i A').' (Phnom Penh time)',
                'buyer_note' => $data['buyer_note'] ?? null,
                'expires_at' => now()->addHours(2),
            ]);

            foreach ($listings as $listing) {
                $reserved = Listing::query()
                    ->whereKey($listing->getKey())
                    ->where('status', 'available')
                    ->update(['status' => 'reserved', 'updated_at' => now()]);

                if ($reserved !== 1) {
                    throw ValidationException::withMessages([
                        'listing_ids' => 'An item was just reserved by another student. Refresh your cart and try again.',
                    ]);
                }

                $order->items()->create([
                    'listing_id' => $listing->getKey(),
                    'title_snapshot' => $listing->title,
                    'type' => $listing->type,
                    'unit_price_minor' => $listing->price_minor,
                    'currency' => $listing->currency,
                ]);
            }

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Your reservation request was sent to the seller. The items are held for two hours while they respond.');
    }

    /**
     * Show a persisted order to its buyer or seller.
     */
    public function show(Order $order): View
    {
        abort_unless(in_array(auth()->id(), [$order->buyer_id, $order->seller_id], true), 404);

        $order->load(['buyer', 'seller', 'items', 'payments']);

        return view('orders.show', ['order' => $order]);
    }

    /**
     * Accept a pending reservation and extend its hold for the meetup.
     */
    public function accept(Order $order): RedirectResponse
    {
        abort_unless(auth()->id() === $order->seller_id, 404);

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== 'pending_seller' || $lockedOrder->expires_at?->isPast()) {
                throw ValidationException::withMessages([
                    'order' => 'This reservation request has expired or was already handled.',
                ]);
            }

            $lockedOrder->update([
                'status' => 'accepted',
                'accepted_at' => now(),
                'expires_at' => now()->addHours(48),
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'You accepted the reservation. The items are held for up to 48 hours for the meetup.');
    }

    /**
     * Record one party's handover confirmation and complete the order when both agree.
     */
    public function confirmHandover(Order $order): RedirectResponse
    {
        abort_unless(in_array(auth()->id(), [$order->buyer_id, $order->seller_id], true), 404);

        $completed = DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== 'accepted') {
                throw ValidationException::withMessages([
                    'order' => 'Only an accepted order can have its handover confirmed.',
                ]);
            }

            if (auth()->id() === $lockedOrder->buyer_id) {
                $lockedOrder->buyer_handover_confirmed_at ??= now();
            } else {
                $lockedOrder->seller_handover_confirmed_at ??= now();
            }

            $completed = $lockedOrder->buyer_handover_confirmed_at !== null
                && $lockedOrder->seller_handover_confirmed_at !== null;

            if ($completed) {
                $lockedOrder->status = 'completed';
                $lockedOrder->expires_at = null;

                Listing::query()
                    ->whereIn('id', $lockedOrder->items()->pluck('listing_id'))
                    ->where('status', 'reserved')
                    ->update(['status' => 'sold', 'updated_at' => now()]);
            }

            $lockedOrder->save();

            return $completed;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', $completed
                ? 'Both parties confirmed the handover. The order is complete and its listings are marked sold.'
                : 'Your handover confirmation was recorded. The order will complete when the other party confirms.');
    }

    /**
     * Cancel an active order, recording a refund-pending state when payment was collected.
     */
    public function cancel(Order $order): RedirectResponse
    {
        abort_unless(in_array(auth()->id(), [$order->buyer_id, $order->seller_id], true), 404);

        $refundPending = DB::transaction(function () use ($order): bool {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            if (! in_array($lockedOrder->status, ['pending_seller', 'accepted'], true)) {
                throw ValidationException::withMessages([
                    'order' => 'This order is no longer active and cannot be cancelled.',
                ]);
            }

            $pendingPayment = $lockedOrder->payments()
                ->where('status', 'pending')
                ->where('expires_at', '>', now())
                ->exists();

            if ($pendingPayment) {
                throw ValidationException::withMessages([
                    'order' => 'A Bakong payment is still pending. Wait for its QR window to end before cancelling this order.',
                ]);
            }

            if ($lockedOrder->buyer_handover_confirmed_at || $lockedOrder->seller_handover_confirmed_at) {
                throw ValidationException::withMessages([
                    'order' => 'A party has already confirmed the handover. Contact marketplace support if you need help resolving this order.',
                ]);
            }

            $hasCollectedPayment = $lockedOrder->payments()->where('status', 'paid')->exists();

            if ($hasCollectedPayment) {
                $lockedOrder->update(['status' => 'refund_pending', 'expires_at' => null]);

                return true;
            }

            $lockedOrder->update(['status' => 'cancelled', 'expires_at' => null]);

            $listingIds = $lockedOrder->items()->pluck('listing_id');
            Listing::query()
                ->whereIn('id', $listingIds)
                ->where('status', 'reserved')
                ->update(['status' => 'available', 'updated_at' => now()]);

            return false;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', $refundPending
                ? 'Cancellation recorded. The marketplace must process and confirm a refund before this order closes or the listings are released.'
                : 'The order was cancelled and its available listings were released.');
    }
}
