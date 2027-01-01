@extends('layouts.app')

@section('title', 'Bakong KHQR Payment — PsaNisit')

@section('content')
    @php
        $formatAmount = fn (): string => $order->currency === 'KHR'
            ? '៛'.number_format($payment->amount_minor)
            : '$'.number_format($payment->amount_minor / 100, $payment->amount_minor % 100 === 0 ? 0 : 2);
    @endphp

    <div
        data-bakong-payment
        data-status-url="{{ $statusUrl }}"
        data-retry-url="{{ $retryUrl }}"
        data-expires-at="{{ $expiresAt?->toIso8601String() }}"
        class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8"
    >
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase">Bakong KHQR</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900">Scan to pay {{ $formatAmount() }}</h1>
                    <p class="mt-2 text-sm text-slate-600">Order {{ $order->order_number }}</p>
                </div>
                <span data-bakong-status-badge class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800">
                    Waiting for payment
                </span>
            </div>

            <div class="mt-7 grid gap-7 sm:grid-cols-[280px_1fr]">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <img
                        src="data:image/svg+xml;base64,{{ $qrSvgBase64 }}"
                        alt="Bakong KHQR payment QR code"
                        class="mx-auto h-auto w-full max-w-[240px]"
                    >
                    <p class="mt-3 text-center text-xs font-semibold text-slate-600">
                        Scan with Bakong or any KHQR-compatible banking app.
                    </p>
                </div>

                <div>
                    <dl class="space-y-3 rounded-2xl bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Amount</dt>
                            <dd class="font-bold text-slate-900">{{ $formatAmount() }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Currency</dt>
                            <dd class="font-bold text-slate-900">{{ $payment->currency }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Transaction ID</dt>
                            <dd class="font-mono text-xs font-bold text-slate-900">{{ $payment->provider_transaction_id }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">QR expires</dt>
                            <dd data-bakong-countdown class="font-bold text-slate-900">{{ $expiresAt?->format('d M Y, g:i A') }}</dd>
                        </div>
                    </dl>

                    <div data-bakong-status-panel class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        Keep this page open. The backend will check Bakong and only mark the order paid after a verified successful response.
                    </div>

                    <form data-bakong-retry-form method="POST" action="{{ $retryUrl }}" class="mt-5 hidden">
                        @csrf
                        <button type="submit" class="rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                            Generate a new KHQR
                        </button>
                    </form>

                    <a href="{{ route('orders.show', $order) }}" class="mt-5 inline-flex text-sm font-semibold text-emerald-800 hover:underline">
                        Back to order
                    </a>
                </div>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const page = document.querySelector('[data-bakong-payment]');
            if (!page) return;

            const statusUrl = page.dataset.statusUrl;
            const statusPanel = page.querySelector('[data-bakong-status-panel]');
            const statusBadge = page.querySelector('[data-bakong-status-badge]');
            const retryForm = page.querySelector('[data-bakong-retry-form]');
            const countdown = page.querySelector('[data-bakong-countdown]');
            const expiresAt = Date.parse(page.dataset.expiresAt || '');
            let timer = null;

            const setStatus = (status, message) => {
                const labels = {
                    pending: ['Waiting for payment', 'bg-amber-50 text-amber-800'],
                    paid: ['Paid', 'bg-emerald-50 text-emerald-800'],
                    failed: ['Payment failed', 'bg-rose-50 text-rose-800'],
                    expired: ['QR expired', 'bg-slate-100 text-slate-700'],
                    unavailable: ['Verification unavailable', 'bg-amber-50 text-amber-800'],
                };
                const label = labels[status] || ['Checking payment', 'bg-slate-100 text-slate-700'];
                statusBadge.textContent = label[0];
                statusBadge.className = `rounded-full px-3 py-1.5 text-xs font-bold ${label[1]}`;
                statusPanel.textContent = message || label[0];
                retryForm.classList.toggle('hidden', !['failed', 'expired'].includes(status));
            };

            const updateCountdown = () => {
                if (!Number.isFinite(expiresAt)) return;
                const remaining = Math.max(0, expiresAt - Date.now());
                const minutes = Math.floor(remaining / 60000);
                const seconds = Math.floor((remaining % 60000) / 1000);
                countdown.textContent = remaining === 0
                    ? 'Expired'
                    : `${minutes}:${String(seconds).padStart(2, '0')} remaining`;
            };

            const checkStatus = async () => {
                try {
                    const response = await fetch(statusUrl, {
                        headers: { Accept: 'application/json' },
                    });
                    const result = await response.json();
                    if (result.status === 'paid') {
                        setStatus('paid', 'Bakong verified the payment. Your order is marked paid.');
                        window.clearInterval(timer);
                        window.setTimeout(() => window.location.assign(@json(route('orders.show', $order))), 1200);
                        return;
                    }
                    if (result.status === 'failed') {
                        setStatus('failed', 'Bakong reported a failed transaction. Generate a new KHQR to retry.');
                        window.clearInterval(timer);
                        return;
                    }
                    if (result.status === 'expired') {
                        setStatus('expired', 'The QR expired. Generate a new KHQR to retry.');
                        window.clearInterval(timer);
                        return;
                    }
                    if (result.status === 'unavailable') {
                        setStatus('unavailable', result.message || 'Bakong verification is temporarily unavailable.');
                        return;
                    }
                    setStatus('pending', 'Waiting for a verified Bakong transaction.');
                } catch {
                    setStatus('unavailable', 'Could not reach the server. Retrying verification.');
                }
            };

            updateCountdown();
            window.setInterval(updateCountdown, 1000);
            checkStatus();
            timer = window.setInterval(checkStatus, 5000);
        })();
    </script>
@endsection
