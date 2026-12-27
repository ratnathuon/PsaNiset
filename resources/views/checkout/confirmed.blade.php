@extends('layouts.app')

@section('title', 'Order Confirmed — PsaNisit')

@section('content')
    <div data-confirmed-page class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Top Breadcrumb Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                <a
                    href="{{ route('marketplace') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#026B4A] shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Back to Marketplace</span>
                </a>

                <nav aria-label="Breadcrumb" class="hidden items-center gap-1.5 text-slate-500 sm:flex">
                    <a href="{{ route('marketplace') }}" class="transition hover:text-[#026B4A]">Marketplace</a>
                    <span>/</span>
                    <span>Shopping Cart</span>
                    <span>/</span>
                    <span>Checkout</span>
                    <span>/</span>
                    <span>Payment</span>
                    <span>/</span>
                    <span class="font-medium text-slate-700">Confirmed</span>
                </nav>
            </div>

            <span class="inline-flex items-center rounded-full bg-[#D7F6E4] px-3.5 py-1.5 text-xs font-semibold text-[#006B4F]">
                Step 4 of 4
            </span>
        </div>

        {{-- 4-Step Progress Bar (All Completed) --}}
        <x-checkout-stepper :current="4" />

        {{-- Hero Confirmation Banner --}}
        <section class="mt-6 rounded-3xl border border-[#DCE6F5] bg-white p-6 text-center shadow-2xs sm:p-10">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#D7F6E4] text-[#006B4F]">
                <x-lucide-check-circle-2 class="h-7 w-7" aria-hidden="true" />
            </span>

            <h1 class="mt-4 text-2xl font-bold tracking-tight text-[#0F1B2D] sm:text-3xl">
                Order Confirmed!
            </h1>
            <p class="mx-auto mt-2 max-w-lg text-sm text-slate-500">
                Your campus meetup is booked and verified sellers have been notified. Show your pickup reference when meeting on campus.
            </p>

            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-1.5 text-xs font-bold text-[#0F1B2D]">
                    <span>Order ID:</span>
                    <span data-confirmed-order-id class="text-[#006B4F] tabular-nums">PSN-104829</span>
                    <button
                        type="button"
                        data-copy-order-id
                        aria-label="Copy order ID"
                        class="inline-flex items-center gap-1 rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-600 transition hover:text-[#006B4F]"
                    >
                        <x-lucide-copy class="h-3 w-3" aria-hidden="true" />
                        <span data-copy-label>Copy</span>
                    </button>
                </span>

                <span data-confirmed-method class="inline-flex items-center gap-1.5 rounded-full bg-[#D7F6E4] px-4 py-1.5 text-xs font-semibold text-[#006B4F]">
                    Paid via KHQR (Escrow Protected)
                </span>
            </div>
        </section>

        {{-- Main 2-Column Confirmation Details --}}
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Ordered Items --}}
            <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7 lg:col-span-7">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-lg font-bold tracking-tight text-[#0F1B2D]">Items Reserved</h2>
                    <span data-confirmed-payment-status class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-xs font-semibold text-[#006B4F]">
                        Escrow Active
                    </span>
                </div>

                <div data-confirmed-items class="mt-4 space-y-3"></div>

                <div class="mt-5 flex items-baseline justify-between border-t border-[#E4ECF7] pt-4">
                    <span class="text-sm font-bold text-[#0F1B2D]">Total Amount</span>
                    <span data-confirmed-total class="text-2xl font-bold text-[#006B4F] tabular-nums">$0.00</span>
                </div>
            </section>

            {{-- Right Column: Campus Pickup Pass --}}
            <aside class="space-y-5 lg:col-span-5">
                <div class="rounded-3xl bg-[#003C2D] p-6 text-white shadow-sm sm:p-7">
                    <p class="text-[11px] font-semibold tracking-[0.16em] text-emerald-300 uppercase">
                        Campus Pickup Pass
                    </p>
                    <h2 class="mt-1.5 text-xl font-bold tracking-tight">Meetup Schedule</h2>

                    <div class="mt-5 space-y-3.5 text-xs sm:text-sm">
                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5">
                            <x-lucide-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" aria-hidden="true" />
                            <div>
                                <p class="text-[10px] font-semibold tracking-wider text-emerald-200/80 uppercase">Meetup Location</p>
                                <p data-confirmed-spot class="mt-0.5 font-semibold text-white">RUPP Hun Sen Library Entrance</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5">
                            <x-lucide-clock class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" aria-hidden="true" />
                            <div>
                                <p class="text-[10px] font-semibold tracking-wider text-emerald-200/80 uppercase">Time Slot</p>
                                <p data-confirmed-slot class="mt-0.5 font-semibold text-white">Today, 2:00 – 4:00 PM</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-3.5">
                            <x-lucide-user class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" aria-hidden="true" />
                            <div>
                                <p class="text-[10px] font-semibold tracking-wider text-emerald-200/80 uppercase">Verified Buyer</p>
                                <p data-confirmed-buyer class="mt-0.5 font-semibold text-white">Sokha Chan</p>
                            </div>
                        </div>
                    </div>

                    <p data-confirmed-note class="mt-4 rounded-xl bg-white/5 px-3.5 py-2.5 text-xs italic text-emerald-100/85">
                        Note: Hi! I'll be near the Hun Sen Library steps wearing a white RUPP hoodie.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <a
                        href="{{ route('marketplace') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                    >
                        <x-lucide-shopping-bag class="h-4 w-4" aria-hidden="true" />
                        <span>Continue Shopping</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="flex w-full items-center justify-center rounded-2xl border border-[#DCE6F5] bg-white px-5 py-3 text-sm font-bold text-[#0F1B2D] transition hover:bg-slate-50"
                    >
                        Back to Home
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection
