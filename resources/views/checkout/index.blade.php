@extends('layouts.app')

@section('title', 'Checkout & Meetup — PsaNisit')

@section('content')
    <div data-checkout-page class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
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
            <input type="hidden" name="meetup_time_slot" value="Today, 2:00 – 4:00 PM">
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
                        <label class="block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">Full Name</span>
                            <input
                                type="text"
                                name="full_name"
                                data-checkout-field="fullName"
                                value="{{ auth()->user()?->name ?? 'Sokha Chan' }}"
                                class="mt-1 w-full bg-transparent text-sm font-semibold text-[#0F1B2D] focus:outline-none"
                            >
                        </label>

                        <label class="block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">University Email</span>
                            <input
                                type="email"
                                name="university_email"
                                data-checkout-field="email"
                                value="{{ auth()->user()?->email ?? 'sokha.chan@rupp.edu.kh' }}"
                                class="mt-1 w-full bg-transparent text-sm font-semibold text-[#0F1B2D] focus:outline-none"
                            >
                        </label>

                        <label class="block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">Phone / Telegram</span>
                            <input
                                type="text"
                                name="phone"
                                data-checkout-field="phone"
                                value="+855 12 345 678"
                                class="mt-1 w-full bg-transparent text-sm font-semibold text-[#0F1B2D] focus:outline-none"
                            >
                        </label>

                        <label class="block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                            <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">Home Campus</span>
                            <input
                                type="text"
                                name="home_campus"
                                data-checkout-field="campus"
                                value="{{ auth()->user()?->university ?? 'Royal University of Phnom Penh (RUPP)' }}"
                                class="mt-1 w-full bg-transparent text-sm font-semibold text-[#0F1B2D] focus:outline-none"
                            >
                        </label>
                    </div>
                </section>

                {{-- 2. Campus Meetup Spot & Time Slot --}}
                <section class="rounded-3xl border border-[#DCE6F5] bg-white p-5 shadow-2xs sm:p-7">
                    <h2 class="text-lg font-bold tracking-tight text-[#0F1B2D] sm:text-xl">
                        2. Campus Meetup Spot &amp; Time Slot
                    </h2>

                    @php
                        $meetupSpots = [
                            [
                                'id' => 'rupp-library',
                                'title' => 'RUPP Hun Sen Library Entrance',
                                'subtitle' => 'Public campus area · Security nearby · Ideal for textbook & calculator pickup',
                                'recommended' => true,
                            ],
                            [
                                'id' => 'itc-gate',
                                'title' => 'ITC Main Gate Student Hub',
                                'subtitle' => 'Institute of Technology of Cambodia · Main entrance bench',
                                'recommended' => false,
                            ],
                        ];

                        $timeSlots = [
                            'Today, 2:00 – 4:00 PM',
                            'Tomorrow, 10:00 AM – 12:00 PM',
                            'Tomorrow, 3:00 – 5:00 PM',
                        ];
                    @endphp

                    <div class="mt-5 space-y-3">
                        @foreach ($meetupSpots as $index => $spot)
                            <label
                                data-meetup-spot
                                data-spot-title="{{ $spot['title'] }}"
                                class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border p-4 transition {{ $index === 0 ? 'border-[#006B4F] bg-[#E8F8EF]' : 'border-[#DCE6F5] bg-[#EFF4FD] hover:border-emerald-300' }}"
                            >
                                <div class="flex items-start gap-3.5">
                                    <input
                                        type="radio"
                                        name="meetup_spot"
                                        value="{{ $spot['title'] }}"
                                        {{ $index === 0 ? 'checked' : '' }}
                                        class="mt-1 h-4 w-4 accent-[#006B4F]"
                                    >
                                    <div>
                                        <p class="text-sm font-bold text-[#0F1B2D]">{{ $spot['title'] }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $spot['subtitle'] }}</p>
                                    </div>
                                </div>

                                @if ($spot['recommended'])
                                    <span class="shrink-0 rounded-full bg-[#D7F6E4] px-3 py-1 text-[11px] font-semibold text-[#006B4F]">
                                        Recommended &middot; Free
                                    </span>
                                @endif
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <p class="text-xs font-bold text-[#0F1B2D]">Select Meetup Time Slot</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2.5">
                            @foreach ($timeSlots as $index => $slot)
                                <button
                                    type="button"
                                    data-time-slot="{{ $slot }}"
                                    aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                    class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $index === 0 ? 'bg-[#006B4F] text-white shadow-2xs' : 'border border-[#DCE6F5] bg-[#EFF4FD] text-[#0F1B2D] hover:border-emerald-300' }}"
                                >
                                    {{ $slot }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <label class="mt-6 block rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3 focus-within:border-[#006B4F]">
                        <span class="block text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                            Note to Sellers (Optional)
                        </span>
                        <input
                            type="text"
                            name="buyer_note"
                            data-checkout-field="note"
                            value="Hi! I'll be near the Hun Sen Library steps wearing a white RUPP hoodie."
                            placeholder="Hi! I'll be near the Hun Sen Library steps wearing a white RUPP hoodie."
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
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                        >
                            <span data-checkout-button-label>Request reservation</span>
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
