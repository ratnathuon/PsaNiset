@extends('layouts.app')

@section('title', 'Payment — PsaNisit')

@section('content')
    <div data-payment-page class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Top Breadcrumb Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                <a
                    href="{{ route('checkout') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#026B4A] shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Back to Checkout</span>
                </a>

                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-slate-500">
                    <a href="{{ route('marketplace') }}" class="transition hover:text-[#026B4A]">Marketplace</a>
                    <span>/</span>
                    <a href="{{ route('cart') }}" class="transition hover:text-[#026B4A]">Shopping Cart</a>
                    <span>/</span>
                    <a href="{{ route('checkout') }}" class="transition hover:text-[#026B4A]">Checkout</a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">Payment</span>
                </nav>
            </div>

            <span class="inline-flex items-center rounded-full bg-[#D7F6E4] px-3.5 py-1.5 text-xs font-semibold text-[#006B4F]">
                Step 3 of 4
            </span>
        </div>

        {{-- 4-Step Progress Bar --}}
        <x-checkout-stepper :current="3" />

        {{-- Main 2-Column Payment Grid --}}
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Payment Methods + Meetup Recap --}}
            <div class="space-y-6 lg:col-span-8">
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-lg font-bold tracking-tight text-[#0F1B2D] sm:text-xl">
                            Choose Payment Method
                        </h1>
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#D7F6E4] px-3 py-1 text-xs font-semibold text-[#006B4F]">
                            <x-lucide-shield-check class="h-3.5 w-3.5" aria-hidden="true" />
                            <span>Escrow Protected</span>
                        </span>
                    </div>

                    <div class="mt-5 space-y-3">
                        {{-- Method 1: KHQR --}}
                        <label
                            data-payment-method="khqr"
                            class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-[#006B4F] bg-[#E8F8EF] p-4 transition"
                        >
                            <div class="flex items-start gap-3.5">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="khqr"
                                    checked
                                    class="mt-1 h-4 w-4 accent-[#006B4F]"
                                >
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#006B4F] shadow-2xs">
                                    <x-lucide-qr-code class="h-5 w-5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-[#0F1B2D]">Pay with KHQR (ABA / Bakong)</p>
                                    <p class="mt-0.5 text-xs text-slate-600">
                                        Instant scan with any Cambodian banking app &middot; Held safely in PsaNisit Escrow
                                    </p>
                                </div>
                            </div>

                            <span class="hidden shrink-0 rounded-full bg-[#D7F6E4] px-3 py-1 text-[11px] font-semibold text-[#006B4F] sm:inline-block">
                                Recommended &middot; 0% Fee
                            </span>
                        </label>

                        {{-- Method 2: Cash on Meetup --}}
                        <label
                            data-payment-method="cash"
                            class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-emerald-300"
                        >
                            <div class="flex items-start gap-3.5">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cash"
                                    class="mt-1 h-4 w-4 accent-[#006B4F]"
                                >
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#006B4F] shadow-2xs">
                                    <x-lucide-banknote class="h-5 w-5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-[#0F1B2D]">Cash on Meetup</p>
                                    <p class="mt-0.5 text-xs text-slate-600">
                                        Pay cash directly to the seller after inspecting your items in person on campus
                                    </p>
                                </div>
                            </div>

                            <span class="hidden shrink-0 rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-slate-600 sm:inline-block">
                                Pay in person
                            </span>
                        </label>
                    </div>

                    {{-- KHQR Dynamic Scan Panel --}}
                    <div data-khqr-panel class="mt-6 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-5 sm:p-6">
                        <div class="grid items-center gap-6 md:grid-cols-12">
                            <div class="md:col-span-5">
                                <div class="mx-auto max-w-[230px] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md">
                                    <div class="flex items-center justify-between bg-[#E1232E] px-4 py-2.5 text-white">
                                        <span class="text-sm font-extrabold tracking-wider">KHQR</span>
                                        <span class="text-[10px] font-semibold uppercase opacity-90">Bakong</span>
                                    </div>

                                    <div class="p-4 text-center">
                                        <p class="text-[11px] font-bold tracking-wide text-slate-500 uppercase">PSANISIT ESCROW</p>
                                        <p data-payment-qr-amount class="mt-1 text-2xl font-extrabold text-[#0F1B2D] tabular-nums">$0.00</p>

                                        <div class="mx-auto mt-3 flex h-36 w-36 items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50">
                                            <x-lucide-qr-code class="h-24 w-24 text-[#0F1B2D]" aria-hidden="true" />
                                        </div>

                                        <p class="mt-3 text-[11px] font-medium text-slate-500">
                                            Expires in <span data-khqr-timer class="font-bold text-[#E1232E] tabular-nums">15:00</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4 md:col-span-7">
                                <div>
                                    <p class="text-sm font-bold text-[#0F1B2D]">Scan with your Cambodian banking app</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                        Open ABA Mobile, ACLEDA, Wing, or any Bakong-compatible wallet, scan the KHQR code, and confirm the amount. Your funds stay protected in escrow until campus handover.
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach (['ABA Pay', 'Bakong', 'ACLEDA', 'Wing'] as $bank)
                                        <span class="rounded-full border border-[#DCE6F5] bg-white px-3 py-1 text-[11px] font-bold text-[#0F1B2D]">
                                            {{ $bank }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="flex items-start gap-2.5 rounded-xl bg-white p-3 text-xs text-slate-600">
                                    <x-lucide-shield-check class="mt-0.5 h-4 w-4 shrink-0 text-[#006B4F]" aria-hidden="true" />
                                    <span>After scanning, click <strong>Confirm KHQR Payment</strong> to lock your meetup slot and receive your pickup pass.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Cash on Meetup Panel --}}
                    <div data-cash-panel class="mt-6 hidden rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-5 sm:p-6">
                        <div class="flex items-start gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#D7F6E4] text-[#006B4F]">
                                <x-lucide-banknote class="h-5 w-5" aria-hidden="true" />
                            </span>
                            <div class="space-y-2">
                                <h3 class="text-sm font-bold text-[#0F1B2D]">Cash on Meetup Instructions</h3>
                                <p class="text-xs leading-relaxed text-slate-600">
                                    No prepayment is required today. Meet your verified campus seller in person during daylight hours, inspect the item thoroughly, and hand over USD or KHR cash at pickup.
                                </p>
                                <div class="flex flex-wrap gap-2 pt-1 text-[11px] font-semibold text-[#006B4F]">
                                    <span class="rounded-full bg-white px-3 py-1">Inspect before paying</span>
                                    <span class="rounded-full bg-white px-3 py-1">USD or KHR accepted</span>
                                    <span class="rounded-full bg-white px-3 py-1">Public campus spot</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Meetup Details Recap Card --}}
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-bold text-[#0F1B2D] sm:text-lg">Meetup Schedule Recap</h2>
                        <a href="{{ route('checkout') }}" class="text-xs font-semibold text-[#006B4F] hover:underline">
                            Edit details
                        </a>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3.5">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Buyer</p>
                            <p data-payment-buyer-name class="mt-1 truncate text-xs font-bold text-[#0F1B2D]">Sokha Chan</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3.5">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Meetup Spot</p>
                            <p data-payment-meetup-spot class="mt-1 truncate text-xs font-bold text-[#0F1B2D]">RUPP Hun Sen Library Entrance</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3.5">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Time Slot</p>
                            <p data-payment-time-slot class="mt-1 truncate text-xs font-bold text-[#0F1B2D]">Today, 2:00 – 4:00 PM</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Right Column: Order Summary --}}
            <aside class="space-y-5 lg:sticky lg:top-24 lg:col-span-4">
                <div class="rounded-3xl border border-[#DCE6F5] bg-white p-6 shadow-2xs">
                    <h2 class="text-xl font-bold tracking-tight text-[#0F1B2D]">Order Summary</h2>

                    <div data-payment-items class="mt-4 max-h-60 space-y-2.5 overflow-y-auto"></div>

                    <div class="mt-4 space-y-3 border-t border-[#E4ECF7] pt-4 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span data-payment-subtotal class="font-semibold text-[#0F1B2D] tabular-nums">$0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Campus Meetup</span>
                            <span class="font-semibold text-[#006B4F]">Free</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Escrow Fee (.edu)</span>
                            <span class="font-semibold text-[#006B4F] tabular-nums">$0.00</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-baseline justify-between border-t border-[#E4ECF7] pt-4">
                        <span class="text-base font-bold text-[#0F1B2D]">Total</span>
                        <span data-payment-total class="text-2xl font-bold text-[#006B4F] tabular-nums">$0.00</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        <a
                            href="{{ route('checkout.confirmed') }}"
                            data-complete-order
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                        >
                            <span data-pay-btn-label>Confirm KHQR Payment</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>

                        <a
                            href="{{ route('checkout') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-5 py-3 text-sm font-bold text-[#0F1B2D] transition hover:bg-[#E2ECFA]"
                        >
                            <x-lucide-arrow-left class="h-4 w-4" aria-hidden="true" />
                            <span>Back to Checkout</span>
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl bg-[#003C2D] p-6 text-white shadow-xs">
                    <p class="text-[11px] font-semibold tracking-[0.16em] text-emerald-300 uppercase">
                        Safe campus escrow
                    </p>
                    <h3 class="mt-2 text-base font-bold">100% Protected Student Transactions</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-100/85">
                        Whether you pay with KHQR or Cash on Meetup, you always inspect your items in person on campus before completing the handover.
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection
