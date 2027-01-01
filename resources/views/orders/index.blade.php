@extends('layouts.app')

@section('title', 'My Orders — PsaNisit')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-9 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase">Buyer and seller activity</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">My Orders</h1>
                <p class="mt-2 text-sm text-slate-600">Follow reservation requests, meetup details, and order status.</p>
            </div>
            <a href="{{ route('marketplace') }}" class="rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">Browse listings</a>
        </div>

        <div class="mt-7 space-y-3">
            @forelse ($orders as $order)
                @php
                    $isBuyer = $order->buyer_id === auth()->id();
                    $otherParty = $isBuyer ? $order->seller : $order->buyer;
                    $amount = $order->currency === 'KHR'
                        ? '៛'.number_format($order->subtotal_minor)
                        : '$'.number_format($order->subtotal_minor / 100, $order->subtotal_minor % 100 === 0 ? 0 : 2);
                @endphp
                <a href="{{ route('orders.show', $order) }}" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs transition hover:border-emerald-300 hover:shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $order->order_number }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $isBuyer ? 'Seller' : 'Buyer' }}: {{ $otherParty->name }} · {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-emerald-800">{{ $amount }}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</p>
                        </div>
                    </div>
                    <p class="mt-3 truncate text-sm text-slate-700">
                        {{ $order->items->pluck('title_snapshot')->implode(', ') }}
                    </p>
                </a>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <h2 class="text-lg font-bold text-slate-900">No orders yet</h2>
                    <p class="mt-2 text-sm text-slate-500">Reservation requests and orders you sell will appear here.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
@endsection
