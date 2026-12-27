<?php

use App\Models\Listing;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
    config([
        'services.payway.enabled' => true,
        'services.payway.merchant_id' => 'ec-test-merchant',
        'services.payway.api_key' => 'test-payway-secret',
        'services.payway.base_url' => 'https://checkout-sandbox.payway.com.kh',
    ]);
});

function createAcceptedPayWayOrder(TestCase $testCase): array
{
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $testCase->actingAs($buyer)->post(route('orders.store'), [
        'listing_ids' => [$listing->id],
        'meetup_spot' => 'ITC Main Gate Student Hub',
        'meetup_time_slot' => 'Tomorrow, 10:00 AM – 12:00 PM',
    ]);
    $order = Order::query()->firstOrFail();
    $testCase->actingAs($listing->seller)->patch(route('orders.accept', $order));

    return [$order->fresh(), $buyer];
}

function payWaySignature(array $payload, string $secret): string
{
    ksort($payload);
    $content = '';

    foreach ($payload as $value) {
        $content .= is_array($value) ? (string) json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value;
    }

    return base64_encode(hash_hmac('sha512', $content, $secret, true));
}

test('accepted buyer order creates a signed PayWay KHQR checkout using server amount and currency', function () {
    [$order, $buyer] = createAcceptedPayWayOrder($this);

    $response = $this->actingAs($buyer)
        ->post(route('payments.payway.start', $order));

    $response->assertOk()
        ->assertViewIs('payments.payway-checkout')
        ->assertSee('https://checkout-sandbox.payway.com.kh/api/payment-gateway/v1/payments/purchase', false)
        ->assertSee('name="payment_option" value="abapay_khqr"', false)
        ->assertDontSee('test-payway-secret');

    $payment = Payment::query()->firstOrFail();
    expect($payment->status)->toBe('pending')
        ->and($payment->amount_minor)->toBe($order->subtotal_minor)
        ->and($payment->currency)->toBe($order->currency)
        ->and(strlen($payment->provider_transaction_id))->toBeLessThanOrEqual(20);

    $response->assertViewHas('fields', fn (array $fields): bool => $fields['amount'] === number_format($order->subtotal_minor / 100, 2, '.', '')
        && $fields['currency'] === $order->currency
        && $fields['tran_id'] === $payment->provider_transaction_id
        && $fields['hash'] !== ''
    );
});

test('PayWay remains disabled unless explicitly enabled and configured', function () {
    [$order, $buyer] = createAcceptedPayWayOrder($this);
    config(['services.payway.enabled' => false]);

    $this->actingAs($buyer)
        ->post(route('payments.payway.start', $order))
        ->assertRedirect(route('orders.show', $order))
        ->assertSessionHasErrors('payment');

    expect(Payment::query()->count())->toBe(0);
});

test('valid callback marks payment paid only after PayWay confirms matching amount and currency', function () {
    [$order, $buyer] = createAcceptedPayWayOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'payway',
        'provider_transaction_id' => 'PSN00000000000000001',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(30),
    ]);
    Http::fake([
        '*check-transaction-2' => Http::response([
            'status' => ['code' => '00'],
            'data' => [
                'payment_status_code' => 0,
                'payment_status' => 'APPROVED',
                'total_amount' => 9.0,
                'original_currency' => 'USD',
                'apv' => 'ABC123',
            ],
        ]),
    ]);
    $payload = ['tran_id' => $payment->provider_transaction_id, 'status' => '0', 'payment_type' => 'KHQR'];

    $this->postJson(route('payments.payway.callback'), $payload, [
        'X-PayWay-Hmac-Sha512' => payWaySignature($payload, 'test-payway-secret'),
    ])->assertOk();

    expect($payment->fresh()->status)->toBe('paid')
        ->and($payment->fresh()->provider_reference)->toBe('ABC123')
        ->and($payment->fresh()->paid_at)->not->toBeNull();
});

test('invalid callback signature is rejected without contacting PayWay', function () {
    $this->postJson(route('payments.payway.callback'), [
        'tran_id' => 'PSN00000000000000001',
        'status' => '0',
    ], [
        'X-PayWay-Hmac-Sha512' => 'invalid',
    ])->assertUnauthorized();

    Http::assertNothingSent();
});

test('signed callback with mismatched amount never marks payment paid', function () {
    [$order] = createAcceptedPayWayOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'payway',
        'provider_transaction_id' => 'PSN00000000000000002',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(30),
    ]);
    Http::fake([
        '*check-transaction-2' => Http::response([
            'status' => ['code' => '00'],
            'data' => [
                'payment_status_code' => 0,
                'payment_status' => 'APPROVED',
                'total_amount' => 99.0,
                'original_currency' => 'USD',
                'apv' => 'XYZ789',
            ],
        ]),
    ]);
    $payload = ['tran_id' => $payment->provider_transaction_id, 'status' => '0'];

    $this->postJson(route('payments.payway.callback'), $payload, [
        'X-PayWay-Hmac-Sha512' => payWaySignature($payload, 'test-payway-secret'),
    ])->assertStatus(422);

    expect($payment->fresh()->status)->toBe('failed');
});

test('duplicate callback for paid transaction is idempotent', function () {
    [$order] = createAcceptedPayWayOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'payway',
        'provider_transaction_id' => 'PSN00000000000000003',
        'status' => 'paid',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'paid_at' => now(),
    ]);
    $payload = ['tran_id' => $payment->provider_transaction_id, 'status' => '0'];

    $this->postJson(route('payments.payway.callback'), $payload, [
        'X-PayWay-Hmac-Sha512' => payWaySignature($payload, 'test-payway-secret'),
    ])->assertOk();

    Http::assertNothingSent();
    expect($payment->fresh()->status)->toBe('paid');
});

test('an order cannot be cancelled while an online payment is still pending', function () {
    [$order, $buyer] = createAcceptedPayWayOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'payway',
        'provider_transaction_id' => 'PSN00000000000000004',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => $order->currency,
        'expires_at' => now()->addMinutes(30),
    ]);

    $this->actingAs($buyer)
        ->patch(route('orders.cancel', $order))
        ->assertSessionHasErrors('order');

    expect($order->fresh()->status)->toBe('accepted')
        ->and($payment->fresh()->status)->toBe('pending');
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
