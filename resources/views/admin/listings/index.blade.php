@extends('layouts.app')

@section('title', 'Manage Listings — Admin — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#026B4A]"
                    >
                        <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                        <span>Back to Admin Dashboard</span>
                    </a>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Manage Listings
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        View all listings across the platform, including removed items and listings from suspended users.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EFF4FD] px-3.5 py-1.5 text-xs font-semibold text-slate-700 tabular-nums">
                    <x-lucide-package class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>{{ $listings->total() }} {{ $listings->total() === 1 ? 'listing' : 'listings' }}</span>
                </span>
            </div>

            {{-- Status Tabs, Category & Search --}}
            <div class="mt-6 space-y-4 border-b border-slate-200/80 pb-5">
                @php
                    $statusTabs = [
                        'all' => 'All',
                        'available' => 'Available',
                        'sold' => 'Sold',
                        'removed' => 'Removed',
                    ];
                @endphp

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($statusTabs as $statusKey => $label)
                        @php
                            $isActiveTab = $filters['status'] === $statusKey;
                            $tabParams = array_filter([
                                'status' => $statusKey === 'all' ? null : $statusKey,
                                'category' => $filters['category'] !== 'all' ? $filters['category'] : null,
                                'q' => $filters['q'] !== '' ? $filters['q'] : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('admin.listings.index', $tabParams) }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $isActiveTab ? 'bg-[#026B4A] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:border-emerald-300 hover:text-[#026B4A]' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.listings.index') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    @if ($filters['status'] !== 'all')
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                    @endif

                    <div class="relative flex-1">
                        <x-lucide-search class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true" />
                        <input
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            aria-label="Search listings"
                            placeholder="Title, listing ID, campus, or seller..."
                            class="w-full rounded-full border border-slate-200 bg-white py-2 pr-4 pl-9 text-xs text-slate-900 placeholder:text-slate-400 focus:border-[#026B4A] focus:outline-none sm:text-sm"
                        >
                    </div>

                    <select
                        name="category"
                        aria-label="Filter by category"
                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 focus:border-[#026B4A] focus:outline-none sm:text-sm"
                    >
                        @foreach ($categories as $slug => $label)
                            <option value="{{ $slug }}" {{ $filters['category'] === $slug ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#026B4A] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                    >
                        Apply
                    </button>

                    @if ($filters['q'] !== '' || $filters['status'] !== 'all' || $filters['category'] !== 'all')
                        <a
                            href="{{ route('admin.listings.index') }}"
                            class="inline-flex shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            {{-- Listings Table --}}
            @if ($listings->isNotEmpty())
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                                <th class="py-3 pr-4">Listing</th>
                                <th class="px-4 py-3">Seller</th>
                                <th class="px-4 py-3">Price</th>
                                <th class="px-4 py-3">Category</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="py-3 pl-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($listings as $listing)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <img
                                                src="{{ $listing->photos->first()?->url() ?? asset('images/hero-campus.jpg') }}"
                                                alt="{{ $listing->title }}"
                                                class="h-11 w-11 shrink-0 rounded-xl object-cover border border-slate-200/80"
                                            >
                                            <div class="min-w-0">
                                                <a
                                                    href="{{ route('admin.listings.show', $listing) }}"
                                                    class="font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                                >
                                                    {{ $listing->title }}
                                                </a>
                                                <p class="text-xs text-slate-500">{{ $listing->listing_id }} &middot; {{ $listing->campus_code }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs">
                                        @if ($listing->user)
                                            <a
                                                href="{{ route('admin.users.show', $listing->user) }}"
                                                class="font-semibold text-slate-800 hover:text-[#026B4A] hover:underline"
                                            >
                                                {{ $listing->user->name }}
                                            </a>
                                            @if ($listing->user->isSuspended())
                                                <span class="ml-1 inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">
                                                    Suspended
                                                </span>
                                            @endif
                                            <p class="text-slate-500">{{ $listing->user->email }}</p>
                                        @else
                                            <span class="text-slate-400">Unknown</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-xs font-bold text-slate-800 whitespace-nowrap">
                                        {{ $listing->price }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                        {{ $categories[$listing->category] ?? \Illuminate\Support\Str::title($listing->category) }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ match ($listing->status) {
                                            'available' => 'bg-[#D7F6E4] text-[#006B4F]',
                                            'sold' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-rose-100 text-rose-700',
                                        } }}">
                                            {{ $listing->status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.listings.show', $listing) }}"
                                                class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                                            >
                                                View
                                            </a>
                                            <a
                                                href="{{ route('admin.listings.edit', $listing) }}"
                                                class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#026B4A] transition hover:bg-emerald-100"
                                            >
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($listings->hasPages())
                    <div class="mt-6 border-t border-slate-200/80 pt-5">
                        {{ $listings->links() }}
                    </div>
                @endif
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-[#026B4A]">
                        <x-lucide-search class="h-5 w-5" aria-hidden="true" />
                    </span>
                    <h2 class="mt-3 text-sm font-bold text-slate-900">No listings matched your filters</h2>
                    <p class="mt-1 text-xs text-slate-500">Try clearing your search or switching status/category filters.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
