<?php

namespace App\Console\Commands;

use App\Models\Listing;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('orders:expire-reservations')]
#[Description('Cancel expired seller response reservations and release their listings')]
class ExpireOrderReservations extends Command
{
    public function handle(): int
    {
        $expiredPayments = Payment::query()
            ->where('provider', 'payway')
            ->where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => 'expired', 'updated_at' => now()]);

        $expiredOrderIds = Order::query()
            ->whereIn('status', ['pending_seller', 'accepted'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        $expiredCount = 0;
        $refundPendingCount = 0;

        foreach ($expiredOrderIds as $orderId) {
            DB::transaction(function () use ($orderId, &$expiredCount, &$refundPendingCount): void {
                $order = Order::query()->whereKey($orderId)->lockForUpdate()->first();

                if (! $order || ! in_array($order->status, ['pending_seller', 'accepted'], true) || ! $order->expires_at?->isPast()) {
                    return;
                }

                if ($order->buyer_handover_confirmed_at || $order->seller_handover_confirmed_at) {
                    $order->update(['expires_at' => null]);

                    return;
                }

                if ($order->payments()->where('status', 'paid')->exists()) {
                    $order->update(['status' => 'refund_pending', 'expires_at' => null]);
                    $refundPendingCount++;

                    return;
                }

                $listingIds = $order->items()->pluck('listing_id');
                Listing::query()
                    ->whereIn('id', $listingIds)
                    ->where('status', 'reserved')
                    ->update(['status' => 'available', 'updated_at' => now()]);

                $order->update(['status' => 'expired', 'expires_at' => null]);
                $expiredCount++;
            });
        }

        $this->info("Expired {$expiredCount} order reservation(s), marked {$refundPendingCount} for refund, and expired {$expiredPayments} payment attempt(s).");

        return self::SUCCESS;
    }
}
