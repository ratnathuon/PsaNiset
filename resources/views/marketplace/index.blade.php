@extends('layouts.app')

@section('title', 'Campus Marketplace — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pt-6 pb-2 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-[#003C2D] px-6 py-10 text-white shadow-sm sm:px-10 sm:py-12 lg:px-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-semibold tracking-[0.18em] text-emerald-300 uppercase">
                        Campus marketplace
                    </p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                        Browse campus listings
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/85">
                        Buy, swap, or claim free essentials shared by students across Cambodian universities.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-300/25 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-100">
                    <span class="relative flex h-2.5 w-2.5 items-center justify-center" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="green-point-light relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    {{ $totalCount }} active campus items
                </span>
            </div>

            <form
                method="GET"
                action="{{ route('marketplace') }}"
                class="mt-7 flex flex-col gap-2 rounded-2xl bg-white p-2 shadow-lg sm:flex-row sm:items-center sm:rounded-full"
            >
                <input type="hidden" name="category" value="{{ $filters['category'] }}">
                <input type="hidden" name="type" value="{{ $filters['type'] }}">
                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                <div class="flex flex-1 items-center gap-2.5 pl-3">
                    <x-lucide-search class="h-4 w-4 shrink-0 text-slate-400" aria-hidden="true" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        aria-label="Search marketplace listings"
                        placeholder="Search textbooks, calculators, dorm essentials..."
                        class="w-full bg-transparent py-1.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                    >
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-200 pt-2 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-2">
                    <label for="marketplace-campus-select" class="sr-only">Filter by campus</label>
                    <select
                        id="marketplace-campus-select"
                        name="campus"
                        class="rounded-full bg-transparent px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-none sm:text-sm"
                    >
                        <option value="all" {{ $filters['campus'] === 'all' ? 'selected' : '' }}>All campuses</option>
                        @foreach ($campuses as $campus)
                            <option value="{{ $campus }}" {{ $filters['campus'] === $campus ? 'selected' : '' }}>
                                {{ $campus }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#036B4A] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                    >
                        Search
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        @php
            $typeTabs = [
                'all' => ['label' => 'All items', 'icon' => 'sparkles'],
                'sale' => ['label' => 'For sale', 'icon' => 'tag'],
                'swap' => ['label' => 'Swap', 'icon' => 'repeat'],
                'free' => ['label' => 'Free items', 'icon' => 'gift'],
            ];

            $hasFilters = $filters['q'] !== ''
                || $filters['campus'] !== 'all'
                || $filters['category'] !== 'all'
                || $filters['type'] !== 'all';
        @endphp

        {{-- Listing Type Tabs & Sort --}}
        <div class="flex flex-col gap-4 border-b border-slate-200/80 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($typeTabs as $typeKey => $tab)
                    @php
                        $isActiveType = $filters['type'] === $typeKey;
                        $typeUrl = route('marketplace', array_merge($filters, ['type' => $typeKey]));
                    @endphp
                    <a
                        href="{{ $typeUrl }}"
                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition {{ $isActiveType ? 'bg-[#026B4A] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:border-emerald-300 hover:text-[#026B4A]' }}"
                    >
                        <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-3.5 w-3.5" aria-hidden="true" />
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-4 sm:justify-end">
                <p class="text-xs font-medium text-slate-500">
                    Showing <span class="font-semibold text-slate-900">{{ $items->count() }}</span> {{ $items->count() === 1 ? 'listing' : 'listings' }}
                </p>

                <form method="GET" action="{{ route('marketplace') }}" class="inline-flex items-center gap-2">
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    <input type="hidden" name="campus" value="{{ $filters['campus'] }}">
                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    <input type="hidden" name="type" value="{{ $filters['type'] }}">

                    <label for="marketplace-sort" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                        <x-lucide-arrow-up-down class="h-3.5 w-3.5" aria-hidden="true" />
                        <span class="sr-only sm:not-sr-only">Sort:</span>
                    </label>
                    <select
                        id="marketplace-sort"
                        name="sort"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 focus:border-[#026B4A] focus:outline-none"
                    >
                        <option value="newest" {{ $filters['sort'] === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_asc" {{ $filters['sort'] === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $filters['sort'] === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Category Filter Pills --}}
        <div class="mt-5 flex flex-wrap items-center gap-2">
            @foreach ($categories as $slug => $label)
                @php
                    $isActiveCategory = $filters['category'] === $slug;
                    $categoryUrl = route('marketplace', array_merge($filters, ['category' => $slug]));
                @endphp
                <a
                    href="{{ $categoryUrl }}"
                    class="inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-medium transition {{ $isActiveCategory ? 'bg-[#003C2D] text-white' : 'border border-slate-200/80 bg-white text-slate-600 hover:border-emerald-300 hover:text-[#026B4A]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Active Filter Summary --}}
        @if ($hasFilters)
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-xs text-[#003C2D]">
                <div class="flex flex-wrap items-center gap-2">
                    <x-lucide-sliders-horizontal class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span class="font-semibold">Active filters:</span>
                    @if ($filters['q'] !== '')
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-medium">Search: "{{ $filters['q'] }}"</span>
                    @endif
                    @if ($filters['campus'] !== 'all')
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-medium">Campus: {{ $filters['campus'] }}</span>
                    @endif
                    @if ($filters['type'] !== 'all')
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-medium capitalize">Type: {{ $filters['type'] }}</span>
                    @endif
                    @if ($filters['category'] !== 'all')
                        <span class="rounded-full bg-white px-2.5 py-0.5 font-medium">{{ $categories[$filters['category']] ?? $filters['category'] }}</span>
                    @endif
                </div>

                <a
                    href="{{ route('marketplace') }}"
                    class="inline-flex items-center gap-1 font-semibold text-[#026B4A] hover:underline"
                >
                    <x-lucide-x class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Clear filters</span>
                </a>
            </div>
        @endif

        {{-- Listings Grid --}}
        @if ($items->isNotEmpty())
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($items as $item)
                    <x-item-card
                        :title="$item['title']"
                        :listing-id="$item['id']"
                        :seller-id="$item['seller']['id']"
                        :currency="$item['currency']"
                        :price="$item['price']"
                        :badge="$item['badge']"
                        :campus="$item['campus']"
                        :campus-code="$item['campus_code']"
                        :condition="$item['condition']"
                        :seller="$item['seller']['name']"
                        :pickup-spot="$item['pickup_spot']"
                        :retail="$item['retail_note']"
                        :category="$item['category']"
                        :href="route('marketplace.show', $item['slug'])"
                        :image="$item['image']"
                        :filterable="false"
                        :show-cart-button="true"
                    />
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-[#026B4A]">
                    <x-lucide-search class="h-5 w-5" aria-hidden="true" />
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">No campus listings matched your filters</h2>
                <p class="mt-1 text-sm text-slate-500">Try clearing your search keyword or switching to all campuses.</p>
                <a
                    href="{{ route('marketplace') }}"
                    class="mt-5 inline-flex items-center rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#02553B]"
                >
                    Reset all filters
                </a>
            </div>
        @endif

        @if ($items->hasPages())
            <nav class="mt-8" aria-label="Marketplace listing pages">
                {{ $items->links() }}
            </nav>
        @endif

        {{-- Bottom Marketplace Callout --}}
        <div class="mt-12 flex flex-col items-start justify-between gap-4 rounded-3xl bg-[#D7F6E4] p-6 sm:flex-row sm:items-center sm:p-8">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Sell or share</p>
                <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-900">Have textbooks or dorm gear to pass on?</h2>
                <p class="mt-1 text-sm text-slate-600">Pass useful items on to fellow students at your campus.</p>
            </div>

            @auth
                <a
                    href="{{ route('my.listings.create') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#02553B] sm:text-sm"
                >
                    <x-lucide-plus class="h-4 w-4" aria-hidden="true" />
                    <span>Post an item</span>
                </a>
            @else
                <a
                    href="{{ route('register') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#02553B] sm:text-sm"
                >
                    <x-lucide-user class="h-4 w-4" aria-hidden="true" />
                    <span>Create student account</span>
                </a>
            @endauth
        </div>
    </section>
@endsection
