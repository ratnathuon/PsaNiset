@extends('layouts.app')

@section('title', 'Order '.$order->order_number.' — PsaNisit')

@section('content')
    @php
        $statusLabels = [
            'pending_seller' => 'Waiting for seller',
            'accepted' => 'Accepted',
            'cancelled' => 'Cancelled',
            'expired' => 'Expired',
            'completed' => 'Completed',
            'refund_pending' => 'Refund pending',
        ];
        $formatAmount = fn (?int $minor): string => $order->currency === 'KHR'
            ? '៛'.number_format($minor ?? 0)
            : '$'.number_format(($minor ?? 0) / 100, ($minor ?? 0) % 100 === 0 ? 0 : 2);
        $latestPayment = $order->payments->sortByDesc('id')->first();
        $hasActivePendingPayment = $latestPayment?->status === 'pending' && $latestPayment->expires_at?->isFuture();
    @endphp

    <div
        class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8"
        data-order-page
        data-order-listing-ids="{{ $order->items->pluck('listing_id')->implode(',') }}"
    >
        @if (session('status'))
            <div role="status" class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase">Order request</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $order->order_number }}</h1>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ $order->buyer_id === auth()->id() ? 'Seller' : 'Buyer' }}:
                        {{ $order->buyer_id === auth()->id() ? $order->seller->name : $order->buyer->name }}
                    </p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800">
                    {{ $statusLabels[$order->status] ?? str_replace('_', ' ', ucfirst($order->status)) }}
                </span>
            </div>

            @if ($order->status === 'pending_seller')
                <p class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    The seller has two hours to respond. Your reservation expires {{ $order->expires_at?->diffForHumans() }} if they do not accept.
                    Payment has not been collected.
                </p>
            @endif

            @if ($order->status === 'refund_pending')
                <p role="status" class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    Cancellation is waiting for the marketplace to process and confirm your refund. The listings remain reserved until the provider confirms the refund. Do not send another payment.
                </p>
            @endif

            @if ($order->status === 'accepted' && ($order->buyer_handover_confirmed_at || $order->seller_handover_confirmed_at))
                <p role="status" class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    One student confirmed the handover. The item remains reserved until the other student confirms. Contact marketplace support if you disagree about the handover.
                </p>
            @endif

            @if ($latestPayment)
                <p class="mt-4 rounded-2xl border px-4 py-3 text-sm {{ $latestPayment->status === 'paid' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-slate-200 bg-slate-50 text-slate-700' }}">
                    PayWay payment: <strong>{{ ucfirst($latestPayment->status) }}</strong>
                    @if ($latestPayment->status === 'paid')
                        · verified {{ $latestPayment->paid_at?->diffForHumans() }}. Payment was collected by the marketplace account; seller payout is handled separately.
                    @elseif ($latestPayment->status === 'pending')
                        · waiting for PayWay confirmation. Do not pay again while this is pending.
                    @endif
                </p>
            @endif

            <div class="mt-7 divide-y divide-slate-100 border-y border-slate-100">
                @foreach ($order->items as $item)
                    <div class="flex items-center justify-between gap-4 py-4" data-order-item data-listing-id="{{ $item->listing_id }}">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $item->title_snapshot }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ ucfirst($item->type) }}</p>
                        </div>
                        <span class="font-bold tabular-nums text-slate-900">{{ $formatAmount($item->unit_price_minor) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 flex justify-between text-base font-bold text-slate-900">
                <span>Subtotal</span>
                <span>{{ $formatAmount($order->subtotal_minor) }}</span>
            </div>

            <dl class="mt-7 grid gap-4 rounded-2xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Meetup location</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->meetup_spot }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Requested time</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $order->meetup_time_slot }}</dd>
                </div>
                @if ($order->buyer_note)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-slate-500">Buyer note</dt>
                        <dd class="mt-1 text-slate-800">{{ $order->buyer_note }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('marketplace') }}" class="inline-flex items-center justify-center rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                    Continue browsing
                </a>
                @if (in_array($order->status, ['pending_seller', 'accepted'], true))
                    @if ($order->status === 'accepted' && $order->buyer_id === auth()->id() && $order->subtotal_minor > 0 && $latestPayment?->status !== 'paid')
                        @if (app(\App\Services\PayWayGateway::class)->enabled())
                            <form method="POST" action="{{ route('payments.payway.start', $order) }}">
                                @csrf
                                <button type="submit" class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-sky-700">
                                    Pay by KHQR with Bakong or another bank app · {{ $order->currency }} {{ $order->currency === 'KHR' ? number_format($order->subtotal_minor) : number_format($order->subtotal_minor / 100, 2) }}
                                </button>
                            </form>
                        @else
                            <p class="self-center text-xs text-slate-500">Online payment is disabled until PayWay merchant settings are configured. You can still pay the seller at the meetup.</p>
                        @endif
                    @endif
                    @if ($order->seller_id === auth()->id() && $order->status === 'pending_seller')
                        <form method="POST" action="{{ route('orders.accept', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                                Accept reservation
                            </button>
                        </form>
                    @endif
                    @if ($order->status === 'accepted')
                        @php
                            $isBuyer = $order->buyer_id === auth()->id();
                            $myConfirmation = $isBuyer ? $order->buyer_handover_confirmed_at : $order->seller_handover_confirmed_at;
                            $otherConfirmation = $isBuyer ? $order->seller_handover_confirmed_at : $order->buyer_handover_confirmed_at;
                        @endphp
                        <div class="w-full rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <h2 class="text-sm font-bold text-slate-900">Confirm the meetup handover</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                Confirm only after the item and payment or swap have changed hands. Both students must confirm before the listing is marked sold.
                            </p>
                            @if ($myConfirmation)
                                <p role="status" class="mt-3 text-xs font-semibold text-emerald-800">You confirmed the handover. {{ $otherConfirmation ? 'Both confirmations are recorded.' : 'Waiting for the other student to confirm.' }}</p>
                            @else
                                <form method="POST" action="{{ route('orders.confirm-handover', $order) }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                                        Confirm handover received
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                    @if ($hasActivePendingPayment)
                        <p role="status" class="self-center text-xs text-amber-800">A PayWay attempt is still pending. Cancellation is available after its 30-minute window expires or PayWay reports its final status.</p>
                    @elseif (! $order->buyer_handover_confirmed_at && ! $order->seller_handover_confirmed_at)
                        <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('{{ $latestPayment?->status === 'paid' ? 'Request cancellation and start refund processing? Listings will stay reserved until the refund is confirmed.' : 'Cancel this order and release its listings?' }}');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                {{ $latestPayment?->status === 'paid' ? 'Request cancellation and refund' : 'Cancel order' }}
                            </button>
                        </form>
                    @else
                        <p class="self-center text-xs text-amber-800">A handover has been confirmed by one party. Contact marketplace support if you need help resolving this order.</p>
                    @endif
                @endif
            </div>
        </section>
    </div>
@endsection
