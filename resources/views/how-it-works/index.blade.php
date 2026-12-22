@extends('layouts.app')

@section('title', 'How It Works — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-[#003C2D] px-6 py-12 text-white shadow-sm sm:px-10 sm:py-16 lg:px-12">
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold tracking-[0.18em] text-emerald-300 uppercase">
                    How PsaNisit works
                </p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-5xl">
                    Six simple steps from listing to campus handover
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-emerald-100/90 sm:text-base">
                    Scroll down to watch the campus path sweep through each stage—from verifying your student ID to completing a safe deal in person.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('marketplace') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs font-semibold text-[#003C2D] shadow-xs transition hover:bg-emerald-50 sm:text-sm"
                    >
                        <span>Browse marketplace</span>
                        <x-lucide-chevron-right class="h-4 w-4" aria-hidden="true" />
                    </a>

                    @guest
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-300/35 bg-white/10 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-white/15 sm:text-sm"
                        >
                            <x-lucide-user class="h-4 w-4" aria-hidden="true" />
                            <span>Create student account</span>
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-[#F0F4FF]">
        <div class="mx-auto max-w-6xl px-4 pt-14 pb-6 sm:px-6 lg:px-8 lg:pt-20">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Deal journey</p>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    A cleaner way to trade on campus
                </h2>
                <p class="mt-2.5 text-sm text-slate-600 sm:text-base">
                    Follow the scroll ribbon as it tracks every step from left to right across the page.
                </p>
            </div>
        </div>

        <div data-rope-timeline class="relative mx-auto max-w-6xl px-4 pt-8 pb-24 sm:px-6 lg:px-8 lg:pt-12 lg:pb-28">
            {{-- Dynamic Subject-Tracking Scroll Ribbon --}}
            <svg
                data-rope-svg
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-0 h-full w-full overflow-visible"
            >
                <path
                    data-rope-bg-path
                    fill="none"
                    stroke="#DCEFE4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <path
                    data-rope-fill
                    fill="none"
                    stroke="#026B4A"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <path
                    data-rope-stitch
                    fill="none"
                    stroke="rgba(141, 226, 182, 0.42)"
                    stroke-width="6"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>

            <div class="relative z-10 space-y-20 lg:space-y-32">
                {{-- Step 01 (Left Text | Right Subject) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="left"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 01</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Under 1 minute</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Verify your student ID
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Create your PsaNisit profile using your Cambodian university, school email, and major so classmates know every deal is verified student-to-student.
                            </p>
                        </article>
                    </div>

                    <div class="flex justify-center lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="rounded-3xl border border-slate-900/10 bg-white p-6 shadow-xl">
                                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ asset('images/PsaNisitLogo.jpg') }}" alt="PsaNisit Logo" class="h-8 w-8 rounded-lg object-cover">
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">PsaNisit Student Pass</p>
                                            <p class="text-[11px] text-slate-500">Verified Campus Member</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#D7F6E4] px-2.5 py-1 text-[11px] font-semibold text-[#026B4A]">
                                        <x-lucide-shield-check class="h-3.5 w-3.5" aria-hidden="true" />
                                        <span>Verified</span>
                                    </span>
                                </div>

                                <div class="mt-4 flex items-center gap-4">
                                    <img src="{{ asset('images/logo/RUPP.jpg') }}" alt="RUPP logo" class="h-14 w-14 rounded-2xl border border-slate-200 object-contain p-1.5">
                                    <div class="min-w-0">
                                        <p class="truncate text-base font-bold text-slate-900">Sokha Chan</p>
                                        <p class="truncate text-xs font-medium text-slate-600">Royal University of Phnom Penh</p>
                                        <p class="mt-0.5 truncate text-xs text-[#026B4A]">sokha.chan@rupp.edu.kh · Computer Science</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 02 (Left Subject | Right Text) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="flex justify-center lg:order-1 lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="-rotate-2 rounded-2xl border border-slate-900/10 bg-white p-3 shadow-lg">
                                    <img src="{{ asset('images/item-calculus.jpg') }}" alt="Calculus textbook" class="aspect-[4/3] w-full rounded-xl object-cover">
                                    <div class="mt-2.5 flex items-center justify-between gap-2">
                                        <span class="truncate text-xs font-semibold text-slate-900">Calculus Text</span>
                                        <span class="text-xs font-bold text-[#026B4A]">$8</span>
                                    </div>
                                    <span class="mt-1 inline-block rounded-full bg-[#026B4A] px-2 py-0.5 text-[10px] font-semibold text-white">Sale</span>
                                </div>

                                <div class="translate-y-4 rotate-2 rounded-2xl border border-slate-900/10 bg-white p-3 shadow-lg">
                                    <img src="{{ asset('images/item-laptop.jpg') }}" alt="ThinkPad laptop" class="aspect-[4/3] w-full rounded-xl object-cover">
                                    <div class="mt-2.5 flex items-center justify-between gap-2">
                                        <span class="truncate text-xs font-semibold text-slate-900">ThinkPad X1</span>
                                        <span class="text-xs font-bold text-[#026B4A]">$350</span>
                                    </div>
                                    <span class="mt-1 inline-block rounded-full bg-[#D7F6E4] px-2 py-0.5 text-[10px] font-semibold text-[#003C2D]">Zero Fees</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:order-2 lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="right"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 02</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Zero listing fees</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Browse or list items
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Filter campus listings by university, category, Sale, Swap, or Free—or post your own textbooks, calculators, and dorm gear in seconds.
                            </p>
                        </article>
                    </div>
                </div>

                {{-- Step 03 (Left Text | Right Subject) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="left"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 03</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Buy, swap, or free</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Send a request
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Reach out directly to the seller to confirm the item condition, propose a fair swap, or claim a free giveaway before someone else grabs it.
                            </p>
                        </article>
                    </div>

                    <div class="flex justify-center lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="space-y-3">
                                <div class="ml-auto max-w-xs rounded-2xl rounded-br-sm border border-slate-900/10 bg-white px-4 py-3 shadow-lg">
                                    <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400">
                                        <x-lucide-message-circle class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                                        <span>You · RUPP</span>
                                    </div>
                                    <p class="mt-1 text-sm font-medium text-slate-800">
                                        Hi! Is the Calculus book still available today?
                                    </p>
                                </div>

                                <div class="mr-auto max-w-xs rounded-2xl rounded-bl-sm border border-emerald-200 bg-[#003C2D] px-4 py-3 text-white shadow-lg">
                                    <p class="text-[11px] font-semibold text-emerald-300">Seller · Verified Student</p>
                                    <p class="mt-1 text-sm">
                                        Yes! Let’s meet at the RUPP library at 2:00 PM.
                                    </p>
                                </div>

                                <div class="flex justify-end">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#026B4A] shadow-md">
                                        <x-lucide-send class="h-3.5 w-3.5" aria-hidden="true" />
                                        <span>Request confirmed</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 04 (Left Subject | Right Text) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="flex justify-center lg:order-1 lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="rounded-3xl border border-slate-900/10 bg-white p-5 shadow-xl">
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/item-calculator.jpg') }}" alt="Casio scientific calculator" class="h-20 w-24 shrink-0 rounded-2xl object-cover">
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#026B4A] px-2.5 py-0.5 text-[10px] font-bold tracking-wide text-white uppercase">
                                            <x-lucide-bookmark class="h-3 w-3" aria-hidden="true" />
                                            <span>Reserved</span>
                                        </span>
                                        <p class="mt-1.5 truncate text-sm font-bold text-slate-900">Casio fx-991EX Scientific</p>
                                        <p class="text-xs font-bold text-[#026B4A]">$9 · Held for you</p>
                                    </div>
                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-2.5 rounded-2xl bg-slate-50 p-3 text-xs text-slate-700">
                                    <div class="flex items-center gap-2">
                                        <x-lucide-map-pin class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                                        <span class="truncate font-medium">ITC Main Library</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-lucide-clock class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                                        <span class="truncate font-medium">Today · 2:00 PM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:order-2 lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="right"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 04</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Held exclusively</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Item reserved
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Once both students agree, the listing is held for you with a clear campus pickup spot and time window so nobody wastes a trip.
                            </p>
                        </article>
                    </div>
                </div>

                {{-- Step 05 (Left Text | Right Subject) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="left"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 05</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Public daytime spots</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Meet up on campus
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Meet at busy campus landmarks like the library, student hall, or main gate during daylight hours and inspect the item together.
                            </p>
                        </article>
                    </div>

                    <div class="flex justify-center lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="rounded-3xl border border-slate-900/10 bg-white p-6 shadow-xl">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 text-xs font-bold text-slate-900">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-[#026B4A]">
                                            <x-lucide-users class="h-4 w-4" aria-hidden="true" />
                                        </span>
                                        Campus Meetup Checklist
                                    </span>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#026B4A]">Daytime</span>
                                </div>

                                <ul class="mt-4 space-y-2.5 text-xs text-slate-700">
                                    <li class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-2">
                                        <x-lucide-map-pin class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                                        <span>Meet in public: Library, cafeteria, or student hall</span>
                                    </li>
                                    <li class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-2">
                                        <x-lucide-eye class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                                        <span>Inspect pages, ports, and condition before paying</span>
                                    </li>
                                    <li class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-2">
                                        <x-lucide-wallet class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                                        <span>Pay cash or ABA directly in person</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 06 (Left Subject | Right Text) --}}
                <div data-rope-step class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="flex justify-center lg:order-1 lg:col-span-7">
                        <div data-rope-subject class="relative w-full max-w-md py-4">
                            <div class="rounded-3xl border border-slate-900/10 bg-white p-6 text-center shadow-xl">
                                <div class="relative mx-auto overflow-hidden rounded-2xl bg-[#F7FAF8] px-2 pt-3 pb-1">
                                    <svg
                                        data-handover-scene
                                        viewBox="0 0 360 190"
                                        role="img"
                                        aria-label="Animated cartoon showing a student seller handing textbooks to a student buyer"
                                        class="mx-auto h-44 w-full max-w-[340px] overflow-visible"
                                    >
                                        {{-- Ground Shadow --}}
                                        <ellipse cx="180" cy="174" rx="112" ry="9" fill="#D7F6E4" />

                                        {{-- Celebration Pop Badge & Sparkles (Centered Above Handover) --}}
                                        <g data-handover-pop opacity="0">
                                            <circle cx="180" cy="34" r="17" fill="#026B4A" stroke="#FFFFFF" stroke-width="3" />
                                            <path d="M172.5 34.5 L177.5 39.5 L188.5 28.5" fill="none" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
                                        </g>
                                        <g data-handover-spark opacity="0">
                                            <line x1="152" y1="20" x2="144" y2="13" stroke="#FBBF24" stroke-width="2.6" stroke-linecap="round" />
                                            <line x1="208" y1="20" x2="216" y2="13" stroke="#FBBF24" stroke-width="2.6" stroke-linecap="round" />
                                            <line x1="146" y1="42" x2="137" y2="45" stroke="#34D399" stroke-width="2.6" stroke-linecap="round" />
                                            <line x1="214" y1="42" x2="223" y2="45" stroke="#34D399" stroke-width="2.6" stroke-linecap="round" />
                                        </g>

                                        {{-- Left Cartoon Student: Seller --}}
                                        <g data-handover-seller>
                                            {{-- Backpack --}}
                                            <rect x="74" y="96" width="22" height="36" rx="9" fill="#026B4A" stroke="#0F1B2D" stroke-width="2.4" />
                                            <path d="M78 108 H92" stroke="#D7F6E4" stroke-width="2" stroke-linecap="round" />

                                            {{-- Legs & Shoes --}}
                                            <path d="M102 140 V168" stroke="#0F1B2D" stroke-width="6.5" stroke-linecap="round" />
                                            <path d="M122 140 V168" stroke="#0F1B2D" stroke-width="6.5" stroke-linecap="round" />
                                            <ellipse cx="105" cy="170" rx="8.5" ry="4.5" fill="#026B4A" stroke="#0F1B2D" stroke-width="2" />
                                            <ellipse cx="125" cy="170" rx="8.5" ry="4.5" fill="#026B4A" stroke="#0F1B2D" stroke-width="2" />

                                            {{-- Torso (Mint Campus Shirt) --}}
                                            <rect x="90" y="90" width="44" height="54" rx="16" fill="#D7F6E4" stroke="#0F1B2D" stroke-width="2.5" />
                                            <path d="M106 90 L112 98 L118 90" fill="none" stroke="#0F1B2D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />

                                            {{-- Head & Hair --}}
                                            <circle cx="112" cy="65" r="20" fill="#FFE4CC" stroke="#0F1B2D" stroke-width="2.5" />
                                            <path d="M92 61 C92 44, 132 42, 132 61 C126 54, 118 52, 110 53 C102 54, 97 56, 92 61 Z" fill="#1E293B" stroke="#0F1B2D" stroke-width="2" stroke-linejoin="round" />
                                            <circle cx="107" cy="65" r="2" fill="#0F1B2D" />
                                            <circle cx="119" cy="65" r="2" fill="#0F1B2D" />
                                            <circle cx="103" cy="70" r="3" fill="#FDA4AF" opacity="0.65" />
                                            <circle cx="123" cy="70" r="3" fill="#FDA4AF" opacity="0.65" />
                                            <path d="M108 73 Q113 77 118 73" fill="none" stroke="#0F1B2D" stroke-width="2" stroke-linecap="round" />

                                            {{-- Seller Articulated Arm --}}
                                            <g data-seller-arm>
                                                <path d="M128 104 Q146 108 160 100" fill="none" stroke="#0F1B2D" stroke-width="9" stroke-linecap="round" />
                                                <path d="M128 104 Q146 108 160 100" fill="none" stroke="#FFE4CC" stroke-width="5" stroke-linecap="round" />
                                                <circle cx="128" cy="104" r="4.5" fill="#D7F6E4" />
                                                <circle cx="162" cy="99" r="5" fill="#FFE4CC" stroke="#0F1B2D" stroke-width="2.2" />
                                            </g>
                                        </g>

                                        {{-- Right Cartoon Student: Buyer --}}
                                        <g data-handover-buyer>
                                            {{-- Legs & Shoes --}}
                                            <path d="M238 140 V168" stroke="#334155" stroke-width="6.5" stroke-linecap="round" />
                                            <path d="M258 140 V168" stroke="#334155" stroke-width="6.5" stroke-linecap="round" />
                                            <ellipse cx="235" cy="170" rx="8.5" ry="4.5" fill="#FFFFFF" stroke="#0F1B2D" stroke-width="2" />
                                            <ellipse cx="255" cy="170" rx="8.5" ry="4.5" fill="#FFFFFF" stroke="#0F1B2D" stroke-width="2" />

                                            {{-- Torso (Emerald Campus Hoodie) --}}
                                            <rect x="226" y="90" width="44" height="54" rx="16" fill="#026B4A" stroke="#0F1B2D" stroke-width="2.5" />
                                            <path d="M236 120 H260 V134 C260 138 236 138 236 134 Z" fill="#00553B" stroke="#0F1B2D" stroke-width="1.8" />

                                            {{-- Head & Hair --}}
                                            <circle cx="248" cy="65" r="20" fill="#FFE4CC" stroke="#0F1B2D" stroke-width="2.5" />
                                            <path d="M228 65 C226 44, 270 44, 268 65 C264 55, 256 52, 248 52 C239 52, 232 56, 228 65 Z" fill="#1E293B" stroke="#0F1B2D" stroke-width="2" stroke-linejoin="round" />
                                            <circle cx="242" cy="65" r="2" fill="#0F1B2D" />
                                            <circle cx="254" cy="65" r="2" fill="#0F1B2D" />
                                            <circle cx="237" cy="70" r="3" fill="#FDA4AF" opacity="0.65" />
                                            <circle cx="258" cy="70" r="3" fill="#FDA4AF" opacity="0.65" />
                                            <path d="M243 73 Q248 77 253 73" fill="none" stroke="#0F1B2D" stroke-width="2" stroke-linecap="round" />

                                            {{-- Buyer Articulated Arm --}}
                                            <g data-buyer-arm>
                                                <path d="M232 104 Q214 108 200 100" fill="none" stroke="#0F1B2D" stroke-width="9" stroke-linecap="round" />
                                                <path d="M232 104 Q214 108 200 100" fill="none" stroke="#026B4A" stroke-width="5" stroke-linecap="round" />
                                                <circle cx="232" cy="104" r="4.5" fill="#026B4A" />
                                                <circle cx="198" cy="99" r="5" fill="#FFE4CC" stroke="#0F1B2D" stroke-width="2.2" />
                                            </g>
                                        </g>

                                        {{-- Moving Textbook Stack (Seller -> Buyer) --}}
                                        <g data-handover-item>
                                            {{-- Bottom Book --}}
                                            <rect x="143" y="85" width="38" height="11" rx="3" fill="#026B4A" stroke="#0F1B2D" stroke-width="2" />
                                            <line x1="149" y1="90.5" x2="175" y2="90.5" stroke="#D7F6E4" stroke-width="2" stroke-linecap="round" />
                                            {{-- Top Book --}}
                                            <rect x="145" y="73" width="34" height="11" rx="3" fill="#1E293B" stroke="#0F1B2D" stroke-width="2" />
                                            <line x1="151" y1="78.5" x2="173" y2="78.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                                        </g>
                                    </svg>
                                </div>

                                <div class="mt-2 flex items-center justify-center gap-6 text-[11px] font-semibold">
                                    <span class="rounded-full bg-[#D7F6E4] px-2.5 py-0.5 text-[#026B4A]">Seller</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-600">Buyer</span>
                                </div>

                                <div class="mt-4 flex items-center justify-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#D7F6E4] text-[#026B4A]">
                                        <x-lucide-check-circle-2 class="h-4 w-4" aria-hidden="true" />
                                    </span>
                                    <h4 class="text-base font-bold text-slate-900">Handover Completed!</h4>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Zero platform fees · Verified peer exchange</p>

                                <div class="mt-3 flex items-center justify-center gap-1 text-amber-400">
                                    @for ($star = 0; $star < 5; $star++)
                                        <x-lucide-star data-handover-star class="h-4 w-4 fill-amber-400" aria-hidden="true" />
                                    @endfor
                                </div>
                                <p class="mt-2 text-xs font-medium italic text-slate-600">
                                    “Fast meetup at ITC library, book was just like new!”
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:order-2 lg:col-span-5">
                        <article
                            data-rope-card
                            data-side="right"
                            class="rounded-2xl border border-white/80 bg-[#E4EAE6]/95 p-7 shadow-sm backdrop-blur-xs sm:p-8"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] font-bold tracking-[0.16em] text-[#026B4A] uppercase">Step 06</span>
                                <span class="rounded-full bg-[#D7F6E4] px-3 py-0.5 text-[11px] font-semibold text-[#003C2D]">Peer trust rating</span>
                            </div>
                            <h3 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                                Deal completed
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">
                                Pay cash or ABA directly in person with zero middleman fees, confirm the handover, and leave a rating to build campus trust.
                            </p>
                        </article>
                    </div>
                </div>
            </div>

            <div data-rope-cta class="relative z-10 mt-24 lg:mt-32">
                <div class="pointer-events-none absolute inset-0 z-30 overflow-visible" aria-hidden="true">
                    <svg
                        data-hammer-spark-right
                        viewBox="0 0 48 48"
                        class="absolute -top-5 right-[11%] h-10 w-10 -translate-x-1/2 opacity-0"
                    >
                        <line x1="24" y1="6" x2="24" y2="15" stroke="#FCD34D" stroke-width="3" stroke-linecap="round" />
                        <line x1="10" y1="12" x2="16" y2="19" stroke="#F59E0B" stroke-width="3" stroke-linecap="round" />
                        <line x1="38" y1="12" x2="32" y2="19" stroke="#F59E0B" stroke-width="3" stroke-linecap="round" />
                        <line x1="6" y1="26" x2="14" y2="26" stroke="#FDE68A" stroke-width="2.5" stroke-linecap="round" />
                        <line x1="42" y1="26" x2="34" y2="26" stroke="#FDE68A" stroke-width="2.5" stroke-linecap="round" />
                    </svg>

                    <svg
                        data-hammer-spark-left
                        viewBox="0 0 48 48"
                        class="absolute -top-5 left-[11%] h-10 w-10 -translate-x-1/2 opacity-0"
                    >
                        <line x1="24" y1="6" x2="24" y2="15" stroke="#FCD34D" stroke-width="3" stroke-linecap="round" />
                        <line x1="10" y1="12" x2="16" y2="19" stroke="#F59E0B" stroke-width="3" stroke-linecap="round" />
                        <line x1="38" y1="12" x2="32" y2="19" stroke="#F59E0B" stroke-width="3" stroke-linecap="round" />
                        <line x1="6" y1="26" x2="14" y2="26" stroke="#FDE68A" stroke-width="2.5" stroke-linecap="round" />
                        <line x1="42" y1="26" x2="34" y2="26" stroke="#FDE68A" stroke-width="2.5" stroke-linecap="round" />
                    </svg>

                    <svg
                        data-cta-hammer
                        width="74"
                        height="74"
                        viewBox="0 0 80 80"
                        class="absolute -top-12 left-[82%] opacity-0 drop-shadow-md"
                    >
                        <rect x="34" y="24" width="12" height="44" rx="4" fill="#C98A55" />
                        <rect x="36" y="26" width="3.5" height="39" rx="1.75" fill="#E2AD7B" />
                        <rect x="33" y="61" width="14" height="8" rx="3" fill="#8C5328" />
                        <path
                            d="M17 16C17 12.686 19.686 10 23 10H54C59.523 10 64 14.477 64 20V21C64 25.418 60.418 29 56 29H48L46 25H34L32 29H23C19.686 29 17 26.314 17 23V16Z"
                            fill="#1E293B"
                        />
                        <rect x="19" y="12" width="34" height="5" rx="2.5" fill="#334155" />
                        <rect x="22" y="13.2" width="22" height="2" rx="1" fill="#64748B" />
                        <rect x="12" y="14" width="7" height="11" rx="2" fill="#334155" />
                    </svg>
                </div>

                <div
                    data-rope-cta-card
                    class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-[#026B4A] via-[#026B4A] to-[#017D58] px-6 py-12 text-center text-white shadow-sm sm:px-12"
                >
                    <span
                        data-cta-peg-left
                        aria-hidden="true"
                        class="pointer-events-none absolute top-3.5 left-[12%] z-20 h-3.5 w-3.5 -translate-x-1/2 rounded-full border-2 border-[#8C5328]/60 bg-[#D99B66] shadow-inner"
                    ></span>
                    <span
                        aria-hidden="true"
                        class="pointer-events-none absolute top-3.5 left-1/2 z-20 h-3.5 w-3.5 -translate-x-1/2 rounded-full border-2 border-[#8C5328]/60 bg-[#D99B66] shadow-inner"
                    ></span>
                    <span
                        data-cta-peg-right
                        aria-hidden="true"
                        class="pointer-events-none absolute top-3.5 right-[12%] z-20 h-3.5 w-3.5 translate-x-1/2 rounded-full border-2 border-[#8C5328]/60 bg-[#D99B66] shadow-inner"
                    ></span>

                    <div
                        data-rope-cta-glow
                        aria-hidden="true"
                        class="pointer-events-none absolute -top-16 left-1/2 h-40 w-72 -translate-x-1/2 rounded-full bg-emerald-300/30 blur-3xl"
                    ></div>
                    <div
                        data-rope-cta-shine
                        aria-hidden="true"
                        class="pointer-events-none absolute inset-y-0 -left-1/3 w-1/3 -skew-x-12 bg-gradient-to-r from-transparent via-white/15 to-transparent"
                    ></div>

                    <div class="relative z-10">
                        <span
                            data-rope-cta-item
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-white/10 px-3.5 py-1 text-[11px] font-semibold tracking-[0.14em] text-emerald-100 uppercase"
                        >
                            <span data-rope-cta-dot class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            Connected to campus
                        </span>
                        <h2 data-rope-cta-item class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">
                            Ready to make your first campus deal?
                        </h2>
                        <p data-rope-cta-item class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-emerald-100/90">
                            Explore active listings at RUPP, ITC, NUM, AUPP, CADT, and more—or create your verified student account now.
                        </p>
                        <div data-rope-cta-item class="mt-7 flex flex-wrap items-center justify-center gap-3">
                            <a
                                href="{{ route('marketplace') }}"
                                class="inline-flex items-center rounded-full bg-white px-6 py-3 text-xs font-semibold text-[#026B4A] shadow-xs transition hover:bg-emerald-50 sm:text-sm"
                            >
                                Open Marketplace
                            </a>
                            @guest
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center rounded-full border border-white/30 bg-white/10 px-6 py-3 text-xs font-semibold text-white transition hover:bg-white/20 sm:text-sm"
                                >
                                    Create account
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
