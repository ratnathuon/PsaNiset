<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Listing;
use App\Models\Order;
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

        if (! app()->environment(['local', 'testing']) && (! $buyer->email_verified_at || ! $buyer->student_verified_at)) {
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
                'meetup_spot' => $data['meetup_spot'],
                'meetup_time_slot' => $data['meetup_time_slot'],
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
     * Cancel an active order and release its reserved listings.
     */
    public function cancel(Order $order): RedirectResponse
    {
        abort_unless(in_array(auth()->id(), [$order->buyer_id, $order->seller_id], true), 404);

        DB::transaction(function () use ($order): void {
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
                    'order' => 'A PayWay payment is still pending. Wait for its 30 minute payment window to end before cancelling this order.',
                ]);
            }

            $lockedOrder->update(['status' => 'cancelled', 'expires_at' => null]);

            $listingIds = $lockedOrder->items()->pluck('listing_id');
            Listing::query()
                ->whereIn('id', $listingIds)
                ->where('status', 'reserved')
                ->update(['status' => 'available', 'updated_at' => now()]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'The order was cancelled and its available listings were released.');
    }
}
