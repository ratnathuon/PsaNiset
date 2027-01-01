@extends('layouts.app')

@section('title', 'Checkout & Meetup — PsaNisit')

@section('content')
    <div data-checkout-page class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        @php
            $needsTradeVerification = ! auth()->user()->canContactSellers();
        @endphp
        {{-- Top Breadcrumb Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                <a
                    href="{{ route('cart') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#026B4A] shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Back to Cart</span>
                </a>

                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-slate-500">
                    <a href="{{ route('marketplace') }}" class="transition hover:text-[#026B4A]">Marketplace</a>
                    <span>/</span>
                    <a href="{{ route('cart') }}" class="transition hover:text-[#026B4A]">Shopping Cart</a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">Checkout</span>
                </nav>
            </div>

            <span class="inline-flex items-center rounded-full bg-[#D7F6E4] px-3.5 py-1.5 text-xs font-semibold text-[#006B4F]">
                Step 2 of 4
            </span>
        </div>

        {{-- 4-Step Checkout Progress Bar --}}
        <x-checkout-stepper :current="2" />

        <x-validation-summary />

        {{-- Main 2-Column Checkout Grid --}}
        <form method="POST" action="{{ route('orders.store') }}" data-checkout-form>
            @csrf
        @if ($needsTradeVerification)
            <div role="alert" class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
                <p class="font-semibold">Verification is required before you can reserve an item.</p>
                @if (! auth()->user()->hasVerifiedEmail())
                    <p class="mt-1">Verify your school email first. <a class="font-semibold underline underline-offset-2" href="{{ route('verification.notice') }}">Open email verification</a>.</p>
                @endif
                @if (! auth()->user()->student_verified_at)
                    <p class="mt-1">Your student identity review has not been completed yet.</p>
                @endif
            </div>
        @endif
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Buyer Details + Campus Meetup Spot & Time Slot --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- 1. Verified Student Buyer Details --}}
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-lg font-bold tracking-tight text-[#0F1B2D] sm:text-xl">
                            1. Your Student Account
                        </h1>
                        <span class="inline-flex items-center rounded-full bg-[#D7F6E4] px-3 py-1 text-xs font-semibold text-[#006B4F]">
                            Signed in
                        </span>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">Account name</span>
                            <p class="mt-1 text-sm font-semibold text-[#0F1B2D]">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">School email</span>
                            <p class="mt-1 break-all text-sm font-semibold text-[#0F1B2D]">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 sm:col-span-2">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">University</span>
                            <p class="mt-1 text-sm font-semibold text-[#0F1B2D]">{{ auth()->user()->university }}</p>
                        </div>
                    </div>
                </section>

                {{-- 2. Campus Meetup Spot & Time Slot --}}
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <h2 class="text-lg font-bold tracking-tight text-[#0F1B2D] sm:text-xl">
                        2. Campus Meetup Spot &amp; Time Slot
                    </h2>

                    <div class="mt-5 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4">
                        <p class="text-xs font-bold text-[#0F1B2D]">Seller's public pickup point</p>
                        <p data-checkout-pickup-summary class="mt-1 text-sm text-slate-700">The pickup point for your selected listings will appear here.</p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">The order uses the public pickup point selected by the seller. Agree on any change with the seller before meeting.</p>
                    </div>

                    <label for="meetup_time_slot" class="mt-5 block text-xs font-bold text-[#0F1B2D]">Propose a meetup date and time (Phnom Penh)</label>
                    <input
                        id="meetup_time_slot"
                        name="meetup_time_slot"
                        type="datetime-local"
                        required
                        min="{{ now('Asia/Phnom_Penh')->format('Y-m-d\\TH:i') }}"
                        max="{{ now('Asia/Phnom_Penh')->addDays(30)->format('Y-m-d\\TH:i') }}"
                        value="{{ old('meetup_time_slot') }}"
                        data-checkout-field="timeSlot"
                        class="mt-2 w-full rounded-xl border border-[#DCE6F5] bg-white px-3.5 py-3 text-sm text-[#0F1B2D] focus:border-[#006B4F] focus:outline-none"
                    >
                    <p class="mt-1 text-xs text-slate-500">This is a proposal. The seller can confirm the time in the order conversation.</p>

                    <label class="mt-6 block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                        <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                            Note to Sellers (Optional)
                        </span>
                        <input
                            type="text"
                            name="buyer_note"
                            data-checkout-field="note"
                            value="{{ old('buyer_note') }}"
                            placeholder="Optional: share a useful detail for arranging the meetup."
                            class="mt-1 w-full bg-transparent text-sm font-medium text-[#0F1B2D] placeholder:text-slate-400 focus:outline-none"
                        >
                    </label>
                </section>
            </div>

            {{-- Right Column: Order Review --}}
            <aside class="lg:sticky lg:top-24 lg:col-span-4">
                <div class="rounded-3xl border border-[#DCE6F5] bg-white p-6 shadow-2xs">
                    <h2 class="text-xl font-bold tracking-tight text-[#0F1B2D]">
                        Order Review (<span data-checkout-count-label>0 items</span>)
                    </h2>

                    <p data-checkout-group-note class="mt-2 hidden text-xs text-slate-500"></p>

                    <div data-checkout-items class="mt-4 max-h-72 space-y-3 overflow-y-auto"></div>

                    <div data-checkout-empty class="mt-4 rounded-2xl border border-dashed border-[#DCE6F5] bg-[#EFF4FD] px-4 py-6 text-center">
                        <p class="text-xs font-semibold text-slate-700">No items selected yet</p>
                        <a href="{{ route('marketplace') }}" class="mt-2 inline-block text-xs font-bold text-[#006B4F] hover:underline">
                            Browse Marketplace
                        </a>
                    </div>

                    <div class="mt-5 space-y-3 border-t border-[#E4ECF7] pt-4 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span data-checkout-subtotal class="font-semibold text-[#0F1B2D] tabular-nums">$0.00</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Campus Meetup</span>
                            <span class="font-semibold text-[#006B4F]">Free</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Seller response window</span>
                            <span class="font-semibold text-[#006B4F]">2 hours</span>
                        </div>
                    </div>

                    <div class="mt-4 flex items-baseline justify-between border-t border-[#E4ECF7] pt-4">
                        <span class="text-base font-bold text-[#0F1B2D]">Total</span>
                        <span data-checkout-total class="text-2xl font-bold text-[#006B4F] tabular-nums">$0.00</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        <button
                            type="submit"
                            data-checkout-continue
                            @disabled($needsTradeVerification)
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                        >
                            <span data-checkout-button-label>{{ $needsTradeVerification ? 'Verification required' : 'Request reservation' }}</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </button>
                        <p data-checkout-feedback role="status" aria-live="polite" class="hidden text-center text-xs font-medium text-slate-600"></p>

                        <a
                            href="{{ route('cart') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-5 py-3 text-sm font-bold text-[#0F1B2D] transition hover:bg-[#E2ECFA]"
                        >
                            <x-lucide-arrow-left class="h-4 w-4" aria-hidden="true" />
                            <span>Back to Cart</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
        </form>
    </div>
@endsection
