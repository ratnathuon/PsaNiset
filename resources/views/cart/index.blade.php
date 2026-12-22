@extends('layouts.app')

@section('title', 'Shopping Cart — PsaNisit')

@section('content')
    <div data-full-cart-page class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Top Breadcrumb Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                <a
                    href="{{ route('marketplace') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#026B4A] shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Continue Shopping</span>
                </a>

                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-slate-500">
                    <a href="{{ route('marketplace') }}" class="transition hover:text-[#026B4A]">Marketplace</a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">
                        Shopping Cart (<span data-full-cart-breadcrumb-count>0 items</span>)
                    </span>
                </nav>
            </div>

            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#D7F6E4] px-3.5 py-1.5 text-xs font-semibold text-[#006B4F]">
                <x-lucide-shield-check class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Escrow Protected</span>
            </span>
        </div>

        {{-- 4-Step Checkout Progress Bar --}}
        <x-checkout-stepper :current="1" />

        {{-- Main 2-Column Cart Grid --}}
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Cart Items + Nearby Suggestions --}}
            <div class="space-y-6 lg:col-span-8">
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-xl font-bold tracking-tight text-[#0F1B2D] sm:text-2xl">
                            Your Shopping Cart (<span data-full-cart-count-label>0 items</span>)
                        </h1>
                        <span data-full-cart-sellers class="text-xs font-semibold text-[#006B4F]">
                            0 verified sellers
                        </span>
                    </div>

                    <div data-full-cart-items class="mt-5 space-y-4"></div>

                    <div data-full-cart-empty class="mt-5 rounded-2xl border border-dashed border-[#DCE6F5] bg-[#EFF4FD] px-6 py-12 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#006B4F] shadow-2xs">
                            <x-lucide-shopping-cart class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <h2 class="mt-4 text-base font-bold text-[#0F1B2D]">Your shopping cart is empty</h2>
                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                            Browse textbooks, calculators, and dorm essentials across Cambodian campuses to add items here.
                        </p>
                        <a
                            href="{{ route('marketplace') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#006B4F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00553E] sm:text-sm"
                        >
                            <span>Browse Marketplace</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </section>

                {{-- Add more from nearby campuses --}}
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <h2 class="text-base font-bold tracking-tight text-[#0F1B2D] sm:text-lg">
                        Add more from nearby campuses
                    </h2>

                    @php
                        $nearbyItems = [
                            [
                                'title' => 'Rice cooker 1L',
                                'price' => '$7',
                                'campus' => 'NUM Campus',
                                'campus_code' => 'NUM',
                                'condition' => 'Good',
                                'seller' => 'Sreypov Keo',
                                'pickup_spot' => 'NUM Main Gate',
                                'retail' => 'Retail ~$24',
                                'image' => asset('images/item-rice-cooker.jpg'),
                            ],
                            [
                                'title' => 'Denim jacket size L',
                                'price' => '$6',
                                'campus' => 'Norton Campus',
                                'campus_code' => 'Norton',
                                'condition' => 'Like new',
                                'seller' => 'Kalyan Ouk',
                                'pickup_spot' => 'Norton Student Courtyard',
                                'retail' => 'Retail ~$28',
                                'image' => asset('images/item-denim-jacket.jpg'),
                            ],
                        ];
                    @endphp

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($nearbyItems as $nearby)
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3.5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <img
                                        src="{{ $nearby['image'] }}"
                                        alt="{{ $nearby['title'] }}"
                                        class="h-14 w-14 shrink-0 rounded-xl bg-white object-cover shadow-2xs"
                                    >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-[#0F1B2D]">{{ $nearby['title'] }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">
                                            {{ $nearby['campus_code'] }} &middot; {{ $nearby['condition'] }} &middot; {{ $nearby['price'] }}
                                        </p>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    data-add-to-cart
                                    data-item-title="{{ $nearby['title'] }}"
                                    data-item-price="{{ $nearby['price'] }}"
                                    data-item-campus="{{ $nearby['campus'] }}"
                                    data-item-campus-code="{{ $nearby['campus_code'] }}"
                                    data-item-condition="{{ $nearby['condition'] }}"
                                    data-item-seller="{{ $nearby['seller'] }}"
                                    data-item-pickup="{{ $nearby['pickup_spot'] }}"
                                    data-item-retail="{{ $nearby['retail'] }}"
                                    data-item-image="{{ $nearby['image'] }}"
                                    data-default-label="+ Add"
                                    class="shrink-0 rounded-full bg-[#D7F6E4] px-3.5 py-1.5 text-xs font-bold text-[#006B4F] transition hover:bg-[#006B4F] hover:text-white"
                                >
                                    <span data-add-label>+ Add</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Right Column: Order Summary + Safe Campus Escrow --}}
            <aside class="space-y-5 lg:sticky lg:top-24 lg:col-span-4">
                <div class="rounded-3xl border border-[#DCE6F5] bg-white p-6 shadow-2xs">
                    <h2 class="text-xl font-bold tracking-tight text-[#0F1B2D]">Order Summary</h2>

                    <div class="mt-4 flex items-center justify-between gap-2 rounded-xl border border-[#DCE6F5] bg-[#EFF4FD] px-3.5 py-2.5 text-xs">
                        <span class="truncate font-semibold text-[#0F1B2D]">
                            PSANISITEDU (Applied: Free .edu escrow)
                        </span>
                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#D7F6E4] px-2.5 py-0.5 text-[11px] font-bold text-[#006B4F]">
                            <x-lucide-check class="h-3 w-3" aria-hidden="true" />
                            <span>Active</span>
                        </span>
                    </div>

                    <div class="mt-5 space-y-3 border-b border-[#E4ECF7] pb-4 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Items subtotal (<span data-full-cart-subtotal-count>0</span>)</span>
                            <span data-full-cart-subtotal class="font-semibold text-[#0F1B2D] tabular-nums">$0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Campus Meetup Pickup</span>
                            <span class="font-semibold text-[#006B4F]">Free</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Buyer Escrow Fee (.edu)</span>
                            <span class="font-semibold text-[#0F1B2D] tabular-nums">$0.00</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-baseline justify-between">
                        <span class="text-base font-bold text-[#0F1B2D]">Total</span>
                        <span data-full-cart-total class="text-2xl font-bold text-[#006B4F] tabular-nums">$0.00</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        <a
                            href="{{ route('checkout') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                        >
                            <span>Proceed to Checkout</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>

                        <a
                            href="{{ route('marketplace') }}"
                            class="flex w-full items-center justify-center rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-5 py-3 text-sm font-bold text-[#0F1B2D] transition hover:bg-[#E2ECFA]"
                        >
                            Continue Shopping
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl bg-[#003C2D] p-6 text-white shadow-xs">
                    <p class="text-[11px] font-semibold tracking-[0.16em] text-emerald-300 uppercase">
                        Safe campus escrow
                    </p>
                    <h3 class="mt-2 text-base font-bold">100% Protected Student Transactions</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-100/85">
                        Pay online with ABA KHQR or select Cash on Meetup. Funds are held safely until you inspect your items on campus and confirm.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection
