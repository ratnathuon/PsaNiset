<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\BakongGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    /**
     * Create or reuse a Bakong KHQR payment attempt for an accepted order.
     */
    public function start(Order $order, BakongGateway $gateway): View|RedirectResponse
    {
        abort_unless(auth()->id() === $order->buyer_id, 404);

        if (! $gateway->enabled()) {
            return redirect()
                ->route('orders.show', $order)
                ->withErrors(['payment' => 'Bakong KHQR is not configured yet. Add the SIT/production merchant account, API token, and merchant details before enabling real payments.']);
        }

        $payment = DB::transaction(function () use ($order, $gateway): Payment {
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
                ->where('provider', 'bakong')
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($pendingPayment
                && $pendingPayment->expires_at?->isFuture()
                && filled(data_get($pendingPayment->provider_payload, 'qr_string'))
                && filled(data_get($pendingPayment->provider_payload, 'qr_md5'))) {
                return $pendingPayment;
            }

            if ($pendingPayment) {
                $pendingPayment->update(['status' => 'expired']);
            }

            $payment = $lockedOrder->payments()->create([
                'provider' => 'bakong',
                'status' => 'pending',
                'amount_minor' => $lockedOrder->subtotal_minor,
                'currency' => $lockedOrder->currency,
                'expires_at' => now()->addMinutes((int) config('services.bakong.qr_expiration_minutes', 10)),
            ]);

            $payment->update([
                'provider_transaction_id' => 'PSN'.str_pad((string) $payment->getKey(), 17, '0', STR_PAD_LEFT),
            ]);

            $qr = $gateway->generateQr($payment, $lockedOrder);
            $payment->update([
                'provider_payload' => [
                    'qr_string' => $qr['qr_string'],
                    'qr_md5' => $qr['qr_md5'],
                    'qr_svg' => $qr['qr_svg'],
                    'qr_expiry' => $payment->expires_at?->toIso8601String(),
                    'transaction_id' => $payment->provider_transaction_id,
                ],
            ]);

            return $payment;
        });

        $order->load(['buyer', 'items']);
        $payload = $payment->provider_payload ?? [];

        return view('payments.bakong-checkout', [
            'order' => $order,
            'payment' => $payment,
            'qrSvgBase64' => base64_encode((string) data_get($payload, 'qr_svg', '')),
            'expiresAt' => $payment->expires_at,
            'statusUrl' => route('payments.bakong.status', $order),
            'retryUrl' => route('payments.bakong.start', $order),
        ]);
    }

    /**
     * Check a pending Bakong payment from the server and reconcile it atomically.
     */
    public function status(Order $order, BakongGateway $gateway): JsonResponse
    {
        abort_unless(auth()->id() === $order->buyer_id, 404);

        $payment = Payment::query()
            ->where('order_id', $order->getKey())
            ->where('provider', 'bakong')
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        if (! $payment) {
            $paid = Payment::query()
                ->where('order_id', $order->getKey())
                ->where('provider', 'bakong')
                ->where('status', 'paid')
                ->exists();

            return response()->json([
                'status' => $paid ? 'paid' : 'not_found',
            ]);
        }

        if ($payment->expires_at?->isPast()) {
            $payment->update(['status' => 'expired']);

            return response()->json(['status' => 'expired']);
        }

        try {
            $verification = $gateway->checkTransaction($payment);
        } catch (Throwable $exception) {
            Log::warning('Bakong transaction verification failed.', [
                'payment_id' => $payment->getKey(),
                'exception' => $exception::class,
            ]);

            return response()->json([
                'status' => 'unavailable',
                'message' => 'Bakong verification is temporarily unavailable.',
            ], 503);
        }

        $responseCode = (int) data_get($verification, 'responseCode', -1);
        $responseMessage = (string) data_get($verification, 'responseMessage', '');
        $transaction = (array) data_get($verification, 'data', []);

        if ($responseCode === 0 && $transaction !== []) {
            $expectedAmount = $this->amount($payment->amount_minor, $payment->currency);
            $reportedAmount = $this->amountFromProvider($transaction['amount'] ?? null, $payment->currency);
            $reportedCurrency = strtoupper((string) ($transaction['currency'] ?? ''));
            $reportedToAccount = (string) ($transaction['toAccountId'] ?? '');
            $expectedToAccount = (string) config('services.bakong.merchant_account_id');

            if ($reportedAmount !== $expectedAmount
                || $reportedCurrency !== $payment->currency
                || $reportedToAccount !== $expectedToAccount) {
                Log::warning('Bakong payment amount, currency, or recipient did not match the order.', [
                    'payment_id' => $payment->getKey(),
                    'expected_amount' => $expectedAmount,
                    'reported_amount' => $reportedAmount,
                    'expected_currency' => $payment->currency,
                    'reported_currency' => $reportedCurrency,
                    'expected_to_account' => $expectedToAccount,
                    'reported_to_account' => $reportedToAccount,
                ]);

                DB::transaction(function () use ($payment, $verification): void {
                    $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

                    if ($lockedPayment->status !== 'paid') {
                        $lockedPayment->update([
                            'status' => 'failed',
                            'provider_payload' => array_merge($lockedPayment->provider_payload ?? [], [
                                'verification_response' => $verification,
                                'verification_error' => 'amount_currency_or_recipient_mismatch',
                            ]),
                        ]);
                    }
                });

                return response()->json(['status' => 'failed']);
            }

            DB::transaction(function () use ($payment, $transaction, $verification): void {
                $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

                if ($lockedPayment->status === 'paid') {
                    return;
                }

                $lockedPayment->update([
                    'status' => 'paid',
                    'provider_reference' => (string) ($transaction['hash'] ?? ''),
                    'paid_at' => now(),
                    'provider_payload' => array_merge($lockedPayment->provider_payload ?? [], [
                        'verification_response' => $verification,
                    ]),
                ]);
            });

            return response()->json(['status' => 'paid']);
        }

        $message = strtolower($responseMessage);

        if ($responseCode === 1 && (str_contains($message, 'not found') || str_contains($message, 'could not be found'))) {
            return response()->json(['status' => 'pending']);
        }

        if ($responseCode === 1 && str_contains($message, 'failed')) {
            DB::transaction(function () use ($payment, $verification): void {
                $lockedPayment = Payment::query()->whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

                if ($lockedPayment->status !== 'paid') {
                    $lockedPayment->update([
                        'status' => 'failed',
                        'provider_payload' => array_merge($lockedPayment->provider_payload ?? [], [
                            'verification_response' => $verification,
                        ]),
                    ]);
                }
            });

            return response()->json(['status' => 'failed']);
        }

        if ($responseCode === 1) {
            return response()->json(['status' => 'failed']);
        }

        return response()->json([
            'status' => 'unavailable',
            'message' => 'Bakong verification returned an unexpected response.',
        ], 503);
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
