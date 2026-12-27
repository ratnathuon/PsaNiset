<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PayWayGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class PaymentController extends Controller
{
    /**
     * Prepare a server-signed PayWay checkout form for an accepted order.
     */
    public function start(Order $order, PayWayGateway $gateway): View|RedirectResponse
    {
        abort_unless(auth()->id() === $order->buyer_id, 404);

        if (! $gateway->enabled()) {
            return redirect()
                ->route('orders.show', $order)
                ->withErrors(['payment' => 'Online payment is not configured yet. Arrange payment with the seller at the meetup.']);
        }

        $payment = DB::transaction(function () use ($order): Payment {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== 'accepted') {
                throw ValidationException::withMessages([
                    'payment' => 'The seller must accept the reservation before you can pay online.',
                ]);
            }

            if ($lockedOrder->subtotal_minor <= 0) {
                throw ValidationException::withMessages([
                    'payment' => 'Free and swap orders do not need online payment.',
                ]);
            }

            if ($lockedOrder->payments()->where('status', 'paid')->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'This order already has a confirmed payment. Do not start another payment.',
                ]);
            }

            $pendingPayment = $lockedOrder->payments()
                ->where('provider', 'payway')
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($pendingPayment && $pendingPayment->expires_at?->isFuture()) {
                return $pendingPayment;
            }

            if ($pendingPayment) {
                $pendingPayment->update(['status' => 'expired']);
            }

            $payment = $lockedOrder->payments()->create([
                'provider' => 'payway',
                'status' => 'pending',
                'amount_minor' => $lockedOrder->subtotal_minor,
                'currency' => $lockedOrder->currency,
                'expires_at' => now()->addMinutes(30),
            ]);

            $payment->update([
                'provider_transaction_id' => 'PSN'.str_pad((string) $payment->getKey(), 17, '0', STR_PAD_LEFT),
            ]);

            return $payment;
        });

        $order->load(['buyer', 'items']);

        return view('payments.payway-checkout', [
            'order' => $order,
            'payment' => $payment,
            'fields' => $gateway->checkoutFields($payment, $order),
            'payWayUrl' => config('services.payway.base_url').'/api/payment-gateway/v1/payments/purchase',
        ]);
    }

    /**
     * Verify PayWay's signed callback and reconcile its transaction server-side.
     */
    public function callback(Request $request, PayWayGateway $gateway): Response
    {
        $payload = $request->all();
        $signature = (string) $request->header('X-PayWay-Hmac-Sha512', '');

        if (! $gateway->verifyCallback($payload, $signature)) {
            return response('Invalid callback signature.', 401);
        }

        $transactionId = (string) ($payload['tran_id'] ?? '');
        $payment = Payment::query()
            ->with('order')
            ->where('provider', 'payway')
            ->where('provider_transaction_id', $transactionId)
            ->first();

        if (! $payment) {
            return response('Unknown payment.', 404);
        }

        try {
            $verification = $gateway->checkTransaction($transactionId);
        } catch (Throwable $exception) {
            Log::warning('PayWay transaction verification failed.', [
                'payment_id' => $payment->getKey(),
                'exception' => $exception::class,
            ]);

            return response('Payment verification is temporarily unavailable.', 503);
        }

        if (! $verification || (string) data_get($verification, 'status.code') !== '00') {
            return response('Payment verification is temporarily unavailable.', 503);
        }

        $transaction = (array) data_get($verification, 'data', []);
        $paymentCode = (int) ($transaction['payment_status_code'] ?? -1);
        $paymentStatus = strtoupper((string) ($transaction['payment_status'] ?? ''));

        if ($paymentCode === 0 && $paymentStatus === 'APPROVED') {
            $expectedAmount = $this->amount($payment->amount_minor, $payment->currency);
            $reportedAmount = $this->amountFromProvider($transaction['total_amount'] ?? null, $payment->currency);
            $reportedCurrency = (string) ($transaction['original_currency'] ?? '');

            if ($reportedAmount !== $expectedAmount || $reportedCurrency !== $payment->currency) {
                Log::warning('PayWay payment amount or currency did not match the order.', [
                    'payment_id' => $payment->getKey(),
                    'expected_amount' => $expectedAmount,
                    'reported_amount' => $reportedAmount,
                    'expected_currency' => $payment->currency,
                    'reported_currency' => $reportedCurrency,
                ]);

                DB::transaction(function () use ($payment): void {
                    $lockedOrder = Order::query()->whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
                    $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

                    if (! in_array($lockedPayment->status, ['paid', 'refunded'], true)) {
                        $lockedPayment->update(['status' => 'failed']);
                    }
                });

                return response('Payment amount or currency mismatch.', 422);
            }

            DB::transaction(function () use ($payment, $transaction, $paymentStatus, $payload): void {
                $lockedOrder = Order::query()->whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
                $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

                if ($lockedPayment->status === 'refunded') {
                    return;
                }

                $lockedPayment->update([
                    'status' => 'paid',
                    'provider_reference' => $transaction['apv'] ?? null,
                    'paid_at' => now(),
                    'provider_payload' => [
                        'payment_status' => $paymentStatus,
                        'payment_type' => $payload['payment_type'] ?? null,
                        'bank_ref' => $payload['bank_ref'] ?? null,
                    ],
                ]);

                if (in_array($lockedOrder->status, ['cancelled', 'expired'], true)) {
                    $lockedOrder->update(['status' => 'refund_pending', 'expires_at' => null]);
                }
            });

            return response('OK', 200);
        }

        $status = match ($paymentCode) {
            2 => 'pending',
            3 => 'failed',
            4 => 'refunded',
            7 => 'cancelled',
            default => 'pending',
        };

        DB::transaction(function () use ($payment, $status, $paymentStatus): void {
            $lockedOrder = Order::query()->whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status === 'paid' && $status !== 'refunded') {
                return;
            }

            $lockedPayment->update([
                'status' => $status,
                'provider_payload' => ['payment_status' => $paymentStatus],
            ]);

            if ($status !== 'refunded') {
                return;
            }

            if ($lockedOrder->status === 'refund_pending') {
                $lockedOrder->update(['status' => 'cancelled']);

                Listing::query()
                    ->whereIn('id', $lockedOrder->items()->pluck('listing_id'))
                    ->where('status', 'reserved')
                    ->update(['status' => 'available', 'updated_at' => now()]);
            }
        });

        return response('OK', 200);
    }

    private function amount(int $amountMinor, string $currency): string
    {
        return $currency === 'KHR'
            ? (string) $amountMinor
            : number_format($amountMinor / 100, 2, '.', '');
    }

    private function amountFromProvider(mixed $amount, string $currency): string
    {
        if (! is_numeric($amount)) {
            return '';
        }

        return $currency === 'KHR'
            ? (string) (int) round((float) $amount)
            : number_format((float) $amount, 2, '.', '');
    }
}
