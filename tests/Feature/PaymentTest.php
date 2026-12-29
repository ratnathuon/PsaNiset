<?php

use App\Models\Listing;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\BakongGateway;
use Database\Seeders\ListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Mockery\MockInterface;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ListingSeeder::class);
    config([
        'services.bakong.enabled' => true,
        'services.bakong.base_url' => 'https://sit-api-bakong.nbc.gov.kh',
        'services.bakong.api_token' => 'test-bakong-token',
        'services.bakong.merchant_account_id' => 'test@devb',
        'services.bakong.merchant_name' => 'PsaNisit',
        'services.bakong.merchant_city' => 'Phnom Penh',
        'services.bakong.merchant_id' => '1234567890',
        'services.bakong.acquiring_bank' => 'DEVBKKHPXXX',
        'services.bakong.merchant_category_code' => '5999',
        'services.bakong.qr_expiration_minutes' => 10,
    ]);
});

function createAcceptedBakongOrder(TestCase $testCase): array
{
    $listing = Listing::query()->where('slug', 'casio-fx-991ex-scientific')->firstOrFail();
    $buyer = User::factory()->create();
    $testCase->actingAs($buyer)->post(route('orders.store'), [
        'listing_ids' => [$listing->id],
        'meetup_time_slot' => now('Asia/Phnom_Penh')->addDay()->format('Y-m-d\\TH:i'),
    ]);
    $order = Order::query()->firstOrFail();
    $testCase->actingAs($listing->seller)->patch(route('orders.accept', $order));

    return [$order->fresh(), $buyer];
}

function mockBakongGateway(TestCase $testCase, bool $enabled = true): MockInterface
{
    $gateway = Mockery::mock(BakongGateway::class);
    $gateway->shouldReceive('enabled')->andReturn($enabled);
    app()->instance(BakongGateway::class, $gateway);

    return $gateway;
}

function fakeQrData(): array
{
    return [
        'qr_string' => '0002010102125303400',
        'qr_md5' => '0123456789abcdef0123456789abcdef',
        'qr_svg' => '<svg></svg>',
    ];
}

test('accepted buyer order creates a server-generated Bakong KHQR payment attempt', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('generateQr')
        ->once()
        ->andReturn(fakeQrData());

    $this->actingAs($buyer)
        ->post(route('payments.bakong.start', $order))
        ->assertOk()
        ->assertViewIs('payments.bakong-checkout')
        ->assertSee('Scan to pay')
        ->assertSee('Bakong KHQR');

    $payment = Payment::query()->firstOrFail();
    expect($payment->provider)->toBe('bakong')
        ->and($payment->status)->toBe('pending')
        ->and($payment->amount_minor)->toBe($order->subtotal_minor)
        ->and($payment->currency)->toBe($order->currency)
        ->and(data_get($payment->provider_payload, 'qr_md5'))->toBe(fakeQrData()['qr_md5'])
        ->and($payment->provider_transaction_id)->toStartWith('PSN');
});

test('Bakong remains disabled unless explicitly enabled and configured', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    mockBakongGateway($this, false);

    $this->actingAs($buyer)
        ->post(route('payments.bakong.start', $order))
        ->assertSessionHasErrors('payment');

    expect(Payment::query()->count())->toBe(0);
});

test('pending Bakong payment is reused instead of generating a duplicate QR', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('generateQr')
        ->once()
        ->andReturn(fakeQrData());

    $this->actingAs($buyer)->post(route('payments.bakong.start', $order))->assertOk();
    $this->actingAs($buyer)->post(route('payments.bakong.start', $order))->assertOk();

    expect(Payment::query()->count())->toBe(1);
});

test('verified successful Bakong response marks payment paid only after amount currency and recipient match', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000001',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('checkTransaction')
        ->once()
        ->andReturn([
            'responseCode' => 0,
            'responseMessage' => 'Getting transaction successfully.',
            'data' => [
                'hash' => str_repeat('a', 64),
                'fromAccountId' => 'buyer@devb',
                'toAccountId' => 'test@devb',
                'currency' => 'USD',
                'amount' => 9.0,
            ],
        ]);

    $this->actingAs($buyer)
        ->getJson(route('payments.bakong.status', $order))
        ->assertOk()
        ->assertJson(['status' => 'paid']);

    expect($payment->fresh()->status)->toBe('paid')
        ->and($payment->fresh()->provider_reference)->toBe(str_repeat('a', 64))
        ->and($payment->fresh()->paid_at)->not->toBeNull();
});

test('Bakong amount mismatch never marks payment paid', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000002',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('checkTransaction')->once()->andReturn([
        'responseCode' => 0,
        'responseMessage' => 'Getting transaction successfully.',
        'data' => [
            'hash' => str_repeat('b', 64),
            'toAccountId' => 'test@devb',
            'currency' => 'USD',
            'amount' => 99.0,
        ],
    ]);

    $this->actingAs($buyer)
        ->getJson(route('payments.bakong.status', $order))
        ->assertOk()
        ->assertJson(['status' => 'failed']);

    expect($payment->fresh()->status)->toBe('failed');
});

test('Bakong not found response stays pending while QR is active', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000003',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('checkTransaction')->once()->andReturn([
        'responseCode' => 1,
        'responseMessage' => 'Transaction could not be found. Please check and try again.',
        'data' => null,
    ]);

    $this->actingAs($buyer)
        ->getJson(route('payments.bakong.status', $order))
        ->assertOk()
        ->assertJson(['status' => 'pending']);

    expect($payment->fresh()->status)->toBe('pending');
});

test('Bakong failed response marks attempt failed and retry generates a new QR', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000004',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    $gateway = mockBakongGateway($this);
    $gateway->shouldReceive('checkTransaction')->once()->andReturn([
        'responseCode' => 1,
        'responseMessage' => 'Transaction failed.',
        'data' => null,
    ]);

    $this->actingAs($buyer)
        ->getJson(route('payments.bakong.status', $order))
        ->assertOk()
        ->assertJson(['status' => 'failed']);

    expect($payment->fresh()->status)->toBe('failed');

    $gateway->shouldReceive('generateQr')->once()->andReturn([
        'qr_string' => '0002010102125303401',
        'qr_md5' => 'fedcba9876543210fedcba9876543210',
        'qr_svg' => '<svg></svg>',
    ]);
    $this->actingAs($buyer)
        ->post(route('payments.bakong.start', $order))
        ->assertOk();

    expect(Payment::query()->count())->toBe(2)
        ->and(Payment::query()->where('status', 'pending')->count())->toBe(1);
});

test('expired Bakong QR is marked expired and can be retried', function () {
    [$order, $buyer] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000005',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->subMinute(),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    mockBakongGateway($this);

    $this->actingAs($buyer)
        ->getJson(route('payments.bakong.status', $order))
        ->assertOk()
        ->assertJson(['status' => 'expired']);

    expect($payment->fresh()->status)->toBe('expired');
});

test('official Bakong SDK generates a dynamic merchant QR and MD5', function () {
    [$order] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000006',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
    ]);

    $qr = app(BakongGateway::class)->generateQr($payment, $order);

    expect($qr['qr_string'])->toStartWith('000201')
        ->and($qr['qr_md5'])->toHaveLength(32)
        ->and($qr['qr_svg'])->toContain('<svg');
});

test('Bakong transaction check uses the current official MD5 endpoint and bearer token', function () {
    [$order] = createAcceptedBakongOrder($this);
    $payment = $order->payments()->create([
        'provider' => 'bakong',
        'provider_transaction_id' => 'PSN00000000000000007',
        'status' => 'pending',
        'amount_minor' => $order->subtotal_minor,
        'currency' => 'USD',
        'expires_at' => now()->addMinutes(10),
        'provider_payload' => ['qr_md5' => fakeQrData()['qr_md5']],
    ]);
    Http::fake([
        '*check_transaction_by_md5' => Http::response([
            'responseCode' => 1,
            'responseMessage' => 'Transaction could not be found.',
            'data' => null,
        ]),
    ]);

    $response = app(BakongGateway::class)->checkTransaction($payment);

    expect($response['responseCode'])->toBe(1);
    Http::assertSent(fn ($request): bool => $request->url() === 'https://sit-api-bakong.nbc.gov.kh/v1/check_transaction_by_md5'
        && $request->hasHeader('Authorization', 'Bearer test-bakong-token')
        && $request->data()['md5'] === fakeQrData()['qr_md5']);
});
