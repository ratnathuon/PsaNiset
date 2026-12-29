@extends('layouts.app')

@section('title', $item['title'].' — PsaNisit')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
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

                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-slate-500">
                    <a
                        href="{{ route('marketplace', ['category' => $item['category']]) }}"
                        class="transition hover:text-[#026B4A]"
                    >
                        {{ $item['category_label'] }}
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">{{ $item['title'] }}</span>
                </nav>
            </div>

            <p class="text-xs font-medium text-slate-500">
                Listing <span class="font-semibold text-slate-700">{{ $item['listing_id'] }}</span>
                &middot; {{ $item['posted_at'] }}
            </p>
        </div>

        {{-- Main 2-Column Item Detail Grid --}}
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Gallery, About Item, Safe Campus Meetup --}}
            <div class="space-y-5 lg:col-span-7">
                {{-- Photo Gallery --}}
                <div data-item-gallery class="space-y-3">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-3xl border border-slate-200/80 bg-[#EAF6F0] shadow-xs">
                        <img
                            data-gallery-main
                            src="{{ $item['photos'][0]['src'] }}"
                            alt="{{ $item['title'] }}"
                            class="h-full w-full object-cover object-center transition duration-300"
                        >

                        <span class="absolute top-4 left-4 inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ strtolower($item['badge']) === 'swap' ? 'bg-[#D7F6E4] text-[#024A34]' : 'bg-[#026B4A] text-white' }}">
                            {{ $item['badge'] }}
                        </span>

                        <span
                            data-gallery-counter
                            class="absolute right-4 bottom-4 inline-flex items-center rounded-full bg-slate-900/75 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-xs"
                        >
                            1/{{ count($item['photos']) }} photos
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        @foreach ($item['photos'] as $index => $photo)
                            <button
                                type="button"
                                data-gallery-thumb
                                data-photo-src="{{ $photo['src'] }}"
                                data-photo-position="{{ $photo['position'] }}"
                                data-photo-index="{{ $index + 1 }}"
                                data-photo-total="{{ count($item['photos']) }}"
                                aria-label="View {{ $photo['label'] }}"
                                class="h-16 w-20 overflow-hidden rounded-xl border-2 bg-white transition {{ $index === 0 ? 'border-[#026B4A] ring-2 ring-[#026B4A]/20' : 'border-slate-200 opacity-75 hover:opacity-100' }}"
                            >
                                <img
                                    src="{{ $photo['src'] }}"
                                    alt="{{ $item['title'] }} - {{ $photo['label'] }}"
                                    class="h-full w-full object-cover {{ $photo['position'] }}"
                                >
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- About this item --}}
                <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                    <h2 class="text-lg font-bold tracking-tight text-slate-900">About this item</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        {{ $item['description'] }}
                    </p>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Category</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $item['category_label'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Condition</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $item['condition_detail'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Campus Pickup</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $item['pickup_campus'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Payment</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $item['payment_methods'] }}</p>
                        </div>
                    </div>
                </section>

                {{-- Safe Campus Meetup Banner --}}
                <section class="rounded-3xl bg-[#003C2D] p-6 text-white shadow-xs">
                    <p class="text-[11px] font-semibold tracking-[0.16em] text-emerald-300 uppercase">
                        Safe campus meetup
                    </p>
                    <h3 class="mt-1.5 text-lg font-bold tracking-tight">
                        Recommended pickup: {{ $item['pickup_spot'] }}
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-100/85 sm:text-sm">
                        {{ $item['pickup_tip'] }}
                    </p>
                </section>
            </div>

            {{-- Right Column: Purchase Card + Verified Student Seller --}}
            <aside class="space-y-5 lg:sticky lg:top-24 lg:col-span-5">
                {{-- Purchase Card --}}
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ strtolower($item['badge']) === 'swap' ? 'bg-[#D7F6E4] text-[#024A34]' : 'bg-[#026B4A] text-white' }}">
                            {{ $item['badge'] }}
                        </span>
                        <span class="rounded-full bg-[#D7F6E4] px-2.5 py-0.5 text-[11px] font-semibold text-[#006B4F]">
                            {{ $item['condition'] }}
                        </span>
                        <span class="rounded-full bg-[#EFF4FD] px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                            {{ $item['campus'] }}
                        </span>
                    </div>

                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-[#0F1B2D] sm:text-3xl">
                        {{ $item['title'] }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-baseline gap-2.5">
                        <span class="text-3xl font-extrabold text-[#006B4F] tabular-nums">{{ $item['price'] }}</span>
                        <span class="text-xs font-medium text-slate-500">{{ $item['retail_note'] }}</span>
                    </div>

                    <div class="mt-6 space-y-3">
                        <button
                            type="button"
                            data-add-to-cart
                            data-item-title="{{ $item['title'] }}"
                            data-item-price="{{ $item['price'] }}"
                            data-item-campus="{{ $item['campus'] }}"
                            data-item-campus-code="{{ $item['campus_code'] }}"
                            data-item-condition="{{ $item['condition'] }}"
                            data-item-seller="{{ $item['seller']['name'] }}"
                            data-item-pickup="{{ $item['pickup_spot'] }}"
                            data-item-retail="{{ $item['retail_note'] }}"
                            data-item-image="{{ $item['image'] }}"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#006B4F] px-5 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]"
                        >
                            <x-lucide-shopping-cart class="h-4 w-4" aria-hidden="true" />
                            <span data-add-label>Add to cart</span>
                        </button>

                        <div class="grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                data-favorite-btn
                                aria-pressed="false"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 sm:text-sm"
                            >
                                <x-lucide-heart data-heart-icon class="h-4 w-4 fill-none text-slate-600 transition" aria-hidden="true" />
                                <span>Save item</span>
                            </button>

                            <a
                                href="{{ route('checkout') }}"
                                data-buy-now
                                data-item-title="{{ $item['title'] }}"
                                data-item-price="{{ $item['price'] }}"
                                data-item-campus="{{ $item['campus'] }}"
                                data-item-campus-code="{{ $item['campus_code'] }}"
                                data-item-condition="{{ $item['condition'] }}"
                                data-item-seller="{{ $item['seller']['name'] }}"
                                data-item-pickup="{{ $item['pickup_spot'] }}"
                                data-item-retail="{{ $item['retail_note'] }}"
                                data-item-image="{{ $item['image'] }}"
                                class="inline-flex items-center justify-center rounded-full border border-emerald-200 bg-[#E8F8EF] px-4 py-2.5 text-xs font-bold text-[#006B4F] transition hover:bg-[#006B4F] hover:text-white sm:text-sm"
                            >
                                Buy now
                            </a>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                        <p class="text-xs font-bold text-[#0F1B2D]">How payment is protected</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-600">
                            1. Pay securely &rarr; 2. Seller confirms &rarr; 3. Meet &amp; inspect &rarr; 4. Confirm received
                        </p>
                    </div>
                </div>

                {{-- Verified Student Seller Card --}}
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                    <div class="flex items-center justify-between gap-2 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <span>Verified student seller</span>
                        @if ($item['seller']['reply_time'])
                            <span class="font-medium normal-case tracking-normal text-slate-500">{{ $item['seller']['reply_time'] }}</span>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center gap-3.5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#006B4F] text-sm font-bold text-white">
                            {{ $item['seller']['initials'] }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-[#0F1B2D]">{{ $item['seller']['name'] }}</h2>
                                <span class="rounded-full bg-[#D7F6E4] px-2 py-0.5 text-[10px] font-bold text-[#006B4F]">
                                    Verified .edu
                                </span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $item['seller']['school_year'] }}</p>
                        </div>
                    </div>

                    @if ($item['seller']['rating'] !== null || $item['seller']['deals'] !== null || $item['seller']['member_since'] !== null)
                        <div class="mt-5 grid grid-cols-3 gap-2.5">
                            @if ($item['seller']['rating'] !== null)
                                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-3 py-2.5">
                                    <p class="flex items-center gap-1 text-sm font-bold text-[#0F1B2D]">
                                        <span>{{ $item['seller']['rating'] }}</span>
                                        <x-lucide-star class="h-3.5 w-3.5 fill-amber-400 text-amber-400" aria-hidden="true" />
                                    </p>
                                    @if ($item['seller']['reviews'] !== null)
                                        <p class="text-[10px] text-slate-500">{{ $item['seller']['reviews'] }} reviews</p>
                                    @endif
                                </div>
                            @endif

                            @if ($item['seller']['deals'] !== null)
                                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-3 py-2.5">
                                    <p class="text-sm font-bold text-[#0F1B2D]">{{ $item['seller']['deals'] }}</p>
                                    <p class="text-[10px] text-slate-500">Campus deals</p>
                                </div>
                            @endif

                            @if ($item['seller']['member_since'] !== null)
                                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-3 py-2.5">
                                    <p class="text-sm font-bold text-[#0F1B2D]">{{ $item['seller']['member_since'] }}</p>
                                    <p class="text-[10px] text-slate-500">Member since</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="mt-5 space-y-2.5">
                        <button
                            type="button"
                            data-message-seller-toggle
                            class="flex w-full items-center justify-center rounded-xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-2.5 text-xs font-bold text-[#0F1B2D] transition hover:bg-[#E2ECFA] sm:text-sm"
                        >
                            Message seller
                        </button>

                        <form data-message-seller-form class="hidden space-y-2 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3">
                            <textarea
                                rows="2"
                                required
                                placeholder="Hi {{ $item['seller']['name'] }}, is this still available on campus?"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#006B4F] focus:outline-none"
                            ></textarea>
                            <div class="flex items-center justify-between gap-2">
                                <span data-message-seller-feedback class="hidden text-xs font-semibold text-[#006B4F]">
                                    Message sent!
                                </span>
                                <button
                                    type="submit"
                                    class="ml-auto rounded-full bg-[#006B4F] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#00553E]"
                                >
                                    Send
                                </button>
                            </div>
                        </form>

                        <a
                            href="{{ route('marketplace', ['campus' => $item['campus_code']]) }}"
                            class="flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 sm:text-sm"
                        >
                            View seller's other listings ({{ $item['seller']['other_listings_count'] }})
                        </a>
                    </div>
                </div>

                @auth
                    @if (auth()->id() !== $item['seller_id'])
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                            @if ($hasOpenReport)
                                <p class="flex items-center gap-2 text-xs font-semibold text-amber-700">
                                    <x-lucide-flag class="h-4 w-4 shrink-0" aria-hidden="true" />
                                    <span>You reported this listing (pending admin review).</span>
                                </p>
                            @else
                                <details @if ($errors->has('reason') || $errors->has('report_reason')) open @endif>
                                    <summary class="flex cursor-pointer list-none items-center gap-2 text-xs font-semibold text-slate-600 transition hover:text-rose-600">
                                        <x-lucide-flag class="h-4 w-4 shrink-0" aria-hidden="true" />
                                        <span>Report this listing</span>
                                    </summary>

                                    <form method="POST" action="{{ route('marketplace.report', $item['slug']) }}" class="mt-3 space-y-2.5">
                                        @csrf
                                        <label for="report-reason" class="block text-[11px] font-bold text-slate-700">
                                            Reason for reporting
                                        </label>
                                        <textarea
                                            id="report-reason"
                                            name="reason"
                                            rows="3"
                                            required
                                            maxlength="500"
                                            placeholder="Describe what's wrong with this listing..."
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-rose-400 focus:outline-none"
                                        >{{ old('reason') }}</textarea>
                                        @error('reason')
                                            <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                                        @enderror
                                        @error('report_reason')
                                            <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                                        @enderror
                                        <button
                                            type="submit"
                                            class="inline-flex w-full items-center justify-center rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                        >
                                            Submit report
                                        </button>
                                    </form>
                                </details>
                            @endif
                        </div>
                    @endif
                @endauth
            </aside>
        </div>

        {{-- More from Nearby Campuses --}}
        <section class="mt-14 border-t border-slate-200/80 pt-10">
            <div class="flex items-end justify-between gap-4">
                <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                    More from {{ $item['campus_code'] }} &amp; nearby campuses
                </h2>

                <a
                    href="{{ route('marketplace') }}"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A] transition hover:text-[#003C2D] sm:text-sm"
                >
                    <span>View all</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedItems as $related)
                    <x-item-card
                        :title="$related['title']"
                        :price="$related['price']"
                        :badge="$related['badge']"
                        :campus="$related['campus']"
                        :campus-code="$related['campus_code']"
                        :condition="$related['condition']"
                        :seller="$related['seller']['name']"
                        :pickup-spot="$related['pickup_spot']"
                        :retail="$related['retail_note']"
                        :category="$related['category']"
                        :href="route('marketplace.show', $related['slug'])"
                        :image="$related['image']"
                        :filterable="false"
                    />
                @endforeach
            </div>
        </section>
    </div>
@endsection
