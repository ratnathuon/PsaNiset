<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\Process\Process;

class BakongGateway
{
    public function enabled(): bool
    {
        return (bool) config('services.bakong.enabled')
            && filled(config('services.bakong.api_token'))
            && filled(config('services.bakong.base_url'))
            && filled(config('services.bakong.merchant_account_id'))
            && filled(config('services.bakong.merchant_name'))
            && filled(config('services.bakong.merchant_city'))
            && filled(config('services.bakong.merchant_id'))
            && filled(config('services.bakong.acquiring_bank'));
    }

    /** @return array{qr_string: string, qr_md5: string, qr_svg: string} */
    public function generateQr(Payment $payment, Order $order): array
    {
        if (! $this->enabled()) {
            throw new RuntimeException('Bakong is not configured.');
        }

        $input = [
            'account_id' => (string) config('services.bakong.merchant_account_id'),
            'merchant_name' => (string) config('services.bakong.merchant_name'),
            'merchant_city' => (string) config('services.bakong.merchant_city'),
            'merchant_id' => (int) config('services.bakong.merchant_id'),
            'acquiring_bank' => (string) config('services.bakong.acquiring_bank'),
            'merchant_category_code' => (string) config('services.bakong.merchant_category_code', '5999'),
            'currency' => $payment->currency,
            'amount' => $this->amount($payment->amount_minor, $payment->currency),
            'bill_number' => $order->order_number,
            'store_label' => (string) config('services.bakong.merchant_name'),
            'terminal_label' => 'WEB',
            'expiration_timestamp' => $payment->expires_at?->valueOf(),
        ];

        $process = new Process([
            'node',
            base_path('scripts/bakong-generate.cjs'),
            (string) json_encode($input, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ], base_path());
        $process->setTimeout(15)->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Bakong KHQR generation failed: '.$process->getErrorOutput());
        }

        $response = json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        $qrString = (string) data_get($response, 'data.qr', '');
        $qrMd5 = (string) data_get($response, 'data.md5', '');
        $qrSvg = (string) data_get($response, 'data.svg', '');

        if ((int) data_get($response, 'status.code', -1) !== 0 || $qrString === '' || $qrMd5 === '' || $qrSvg === '') {
            throw new RuntimeException('Bakong KHQR generation returned an invalid response.');
        }

        return [
            'qr_string' => $qrString,
            'qr_md5' => $qrMd5,
            'qr_svg' => $qrSvg,
        ];
    }

    /** @return array<string, mixed> */
    public function checkTransaction(Payment $payment): array
    {
        if (! $this->enabled()) {
            throw new RuntimeException('Bakong is not configured.');
        }

        $md5 = (string) data_get($payment->provider_payload, 'qr_md5', '');

        if ($md5 === '') {
            throw new RuntimeException('Bakong payment is missing its QR MD5.');
        }

        $response = Http::acceptJson()
            ->asJson()
            ->withToken((string) config('services.bakong.api_token'))
            ->timeout(15)
            ->post(rtrim((string) config('services.bakong.base_url'), '/').'/v1/check_transaction_by_md5', [
                'md5' => $md5,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Bakong transaction check failed with HTTP '.$response->status().'.');
        }

        return $response->json() ?? [];
    }

    private function amount(int $amountMinor, string $currency): string
    {
        return $currency === 'KHR'
            ? (string) $amountMinor
            : number_format($amountMinor / 100, 2, '.', '');
    }
}
