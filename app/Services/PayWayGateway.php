<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayWayGateway
{
    public function enabled(): bool
    {
        return (bool) config('services.payway.enabled')
            && filled(config('services.payway.merchant_id'))
            && filled(config('services.payway.api_key'));
    }

    /** @return array<string, string> */
    public function checkoutFields(Payment $payment, Order $order): array
    {
        $merchantId = (string) config('services.payway.merchant_id');
        $apiKey = (string) config('services.payway.api_key');
        $buyer = $order->buyer;
        $nameParts = preg_split('/\s+/', trim((string) $buyer->name), 2) ?: [];
        $items = base64_encode((string) json_encode($order->items->map(fn ($item): array => [
            'name' => $item->title_snapshot,
            'quantity' => 1,
            'price' => $this->amount($item->unit_price_minor ?? 0, $item->currency),
        ])->values()->all(), JSON_UNESCAPED_UNICODE));
        $callbackUrl = base64_encode(route('payments.payway.callback'));

        $fields = [
            'req_time' => now('UTC')->format('YmdHis'),
            'merchant_id' => $merchantId,
            'tran_id' => (string) $payment->provider_transaction_id,
            'amount' => $this->amount($payment->amount_minor, $payment->currency),
            'firstname' => (string) ($buyer->first_name ?: ($nameParts[0] ?? 'Student')),
            'lastname' => (string) ($buyer->last_name ?: ($nameParts[1] ?? '')),
            'email' => (string) $buyer->email,
            'phone' => '',
            'type' => 'purchase',
            'payment_option' => 'abapay_khqr',
            'items' => $items,
            'shipping' => '',
            'currency' => $payment->currency,
            'return_url' => $callbackUrl,
            'cancel_url' => route('orders.show', ['order' => $order, 'payment' => 'cancelled']),
            'skip_success_page' => '1',
            'continue_success_url' => route('orders.show', $order),
            'return_deeplink' => '',
            'custom_fields' => base64_encode((string) json_encode(['order_number' => $order->order_number])),
            'return_params' => $order->order_number,
            'view_type' => 'hosted_view',
            'payment_gate' => '',
            'payout' => '',
            'additional_params' => '',
            'lifetime' => '30',
            'google_pay_token' => '',
            'credit_narration' => '',
            'debit_narration' => '',
        ];

        $hashFields = [
            'req_time', 'merchant_id', 'tran_id', 'amount', 'items', 'shipping',
            'firstname', 'lastname', 'email', 'phone', 'type', 'payment_option',
            'return_url', 'cancel_url', 'continue_success_url', 'return_deeplink',
            'currency', 'custom_fields', 'return_params', 'payout', 'lifetime',
            'additional_params', 'google_pay_token', 'skip_success_page',
            'credit_narration', 'debit_narration',
        ];
        $payload = implode('', array_map(fn (string $key): string => $fields[$key], $hashFields));
        $fields['hash'] = base64_encode(hash_hmac('sha512', $payload, $apiKey, true));

        return $fields;
    }

    /** @param array<string, mixed> $payload */
    public function verifyCallback(array $payload, string $signature): bool
    {
        if (! $this->enabled() || $signature === '') {
            return false;
        }

        ksort($payload);
        $data = '';

        foreach ($payload as $value) {
            $data .= is_array($value)
                ? (string) json_encode($value, JSON_UNESCAPED_UNICODE)
                : (string) $value;
        }

        $expectedSignature = base64_encode(hash_hmac(
            'sha512',
            $data,
            (string) config('services.payway.api_key'),
            true,
        ));

        return hash_equals($expectedSignature, $signature);
    }

    /** @return array<string, mixed>|null */
    public function checkTransaction(string $transactionId): ?array
    {
        if (! $this->enabled()) {
            throw new RuntimeException('PayWay is not configured.');
        }

        $reqTime = now('UTC')->format('YmdHis');
        $merchantId = (string) config('services.payway.merchant_id');
        $apiKey = (string) config('services.payway.api_key');
        $hash = base64_encode(hash_hmac('sha512', $reqTime.$merchantId.$transactionId, $apiKey, true));

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(15)
            ->post(config('services.payway.base_url').'/api/payment-gateway/v1/payments/check-transaction-2', [
                'req_time' => $reqTime,
                'merchant_id' => $merchantId,
                'tran_id' => $transactionId,
                'hash' => $hash,
            ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    private function amount(int $amountMinor, string $currency): string
    {
        return $currency === 'KHR'
            ? (string) $amountMinor
            : number_format($amountMinor / 100, 2, '.', '');
    }
}
