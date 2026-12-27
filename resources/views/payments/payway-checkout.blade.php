<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Opening PayWay checkout</title>
    <style>
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; background: #f8fafc; color: #0f172a; font-family: system-ui, sans-serif; }
        main { width: min(100% - 2rem, 28rem); padding: 2rem; border: 1px solid #e2e8f0; border-radius: 1.5rem; background: white; text-align: center; }
        button { margin-top: 1rem; border: 0; border-radius: 999px; padding: .8rem 1.4rem; background: #065f46; color: white; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <main>
        <h1>Opening secure PayWay checkout</h1>
        <p>Order {{ $order->order_number }} · {{ $payment->currency }} {{ $payment->currency === 'KHR' ? number_format($payment->amount_minor) : number_format($payment->amount_minor / 100, 2) }}</p>
        <p>Scan the KHQR shown by PayWay with Bakong or another KHQR-compatible bank app. Check the merchant and amount before confirming. PsaNisit marks payment complete only after PayWay verifies it with our server.</p>
        <form id="payway-checkout" method="POST" action="{{ $payWayUrl }}">
            @foreach ($fields as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <button type="submit">Continue to PayWay</button>
        </form>
    </main>
    <script>
        window.addEventListener('DOMContentLoaded', () => document.getElementById('payway-checkout').requestSubmit());
    </script>
</body>
</html>
