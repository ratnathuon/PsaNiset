@extends('layouts.app')

@section('title', 'Admin Dashboard — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        {{-- Header & Management Cards --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#D7F6E4] px-3 py-1 text-xs font-bold text-[#006B4F]">
                        <x-lucide-shield-check class="h-3.5 w-3.5" aria-hidden="true" />
                        <span>Module 4 · Administration</span>
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Admin Dashboard
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-600">
                        Live overview of users, listings, and moderation activity.
                    </p>
                </div>

                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 sm:text-sm"
                >
                    <x-lucide-arrow-left class="h-4 w-4" aria-hidden="true" />
                    <span>Back to site</span>
                </a>
            </div>

            {{-- 6 Live Count Cards --}}
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <a
                    href="{{ route('admin.users.index') }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Total Users</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-[#0F1B2D] tabular-nums">{{ $counts['total_users'] }}</p>
                </a>

                <a
                    href="{{ route('admin.users.index', ['status' => 'suspended']) }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-rose-300 hover:bg-rose-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Suspended Users</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-rose-700 tabular-nums">{{ $counts['suspended_users'] }}</p>
                </a>

                <a
                    href="{{ route('admin.listings.index', ['status' => 'available']) }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Active Listings</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-[#006B4F] tabular-nums">{{ $counts['active_listings'] }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500 tabular-nums">
                        {{ $counts['hidden_active_listings'] }} hidden (suspended seller)
                    </p>
                </a>

                <a
                    href="{{ route('admin.listings.index', ['status' => 'sold']) }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-amber-300 hover:bg-amber-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Sold Listings</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-amber-800 tabular-nums">{{ $counts['sold_listings'] }}</p>
                </a>

                <a
                    href="{{ route('admin.listings.index', ['status' => 'removed']) }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-rose-300 hover:bg-rose-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Removed Listings</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-rose-700 tabular-nums">{{ $counts['removed_listings'] }}</p>
                </a>

                <a
                    href="{{ route('admin.reports.index', ['status' => 'open']) }}"
                    class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 transition hover:border-amber-300 hover:bg-amber-50/40"
                >
                    <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Open Reports</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-amber-800 tabular-nums">{{ $counts['open_reports'] }}</p>
                </a>
            </div>

            {{-- Three Management Cards --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <a
                    href="{{ route('admin.users.index') }}"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-[#F8FAFF] p-5 transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#D7F6E4] text-[#006B4F]">
                            <x-lucide-users class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-[#026B4A]">
                            Manage Users
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Search student accounts, inspect profiles and listings, and suspend or reactivate access.
                        </p>
                    </div>
                    <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A]">
                        <span>Open users</span>
                        <x-lucide-arrow-right class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" aria-hidden="true" />
                    </span>
                </a>

                <a
                    href="{{ route('admin.listings.index') }}"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-[#F8FAFF] p-5 transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#D7F6E4] text-[#006B4F]">
                            <x-lucide-package class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-[#026B4A]">
                            Manage Listings
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Review all listings including removed items and suspended sellers, edit details, remove, or restore.
                        </p>
                    </div>
                    <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A]">
                        <span>Open listings</span>
                        <x-lucide-arrow-right class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" aria-hidden="true" />
                    </span>
                </a>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-[#F8FAFF] p-5 transition hover:border-emerald-300 hover:bg-emerald-50/40"
                >
                    <div>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#D7F6E4] text-[#006B4F]">
                            <x-lucide-flag class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <h2 class="mt-4 text-base font-bold text-slate-900 group-hover:text-[#026B4A]">
                            Review Reports
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            Review reported listings, dismiss invalid reports, or remove listings using shared moderation rules.
                        </p>
                    </div>
                    <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A]">
                        <span>Open queue</span>
                        <x-lucide-arrow-right class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" aria-hidden="true" />
                    </span>
                </a>
            </div>
        </div>

        {{-- Recent Activity Grid --}}
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Recent Sign-ups --}}
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900">Recent Sign-ups</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-[#026B4A] hover:underline">View all</a>
                </div>

                @if ($recentUsers->isNotEmpty())
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($recentUsers as $recentUser)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <a
                                        href="{{ route('admin.users.show', $recentUser) }}"
                                        class="truncate text-sm font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                    >
                                        {{ $recentUser->name }}
                                    </a>
                                    <p class="truncate text-xs text-slate-500">{{ $recentUser->email }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    @if ($recentUser->isSuspended())
                                        <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">Suspended</span>
                                    @else
                                        <span class="rounded-full bg-[#EFF4FD] px-2 py-0.5 text-[10px] font-bold capitalize text-slate-700">{{ $recentUser->role }}</span>
                                    @endif
                                    <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $recentUser->created_at?->format('M j') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-500">No users yet.</p>
                @endif
            </div>

            {{-- Recent Listings --}}
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900">Recent Listings</h2>
                    <a href="{{ route('admin.listings.index') }}" class="text-xs font-semibold text-[#026B4A] hover:underline">View all</a>
                </div>

                @if ($recentListings->isNotEmpty())
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($recentListings as $recentListing)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <a
                                        href="{{ route('admin.listings.show', $recentListing) }}"
                                        class="truncate text-sm font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                    >
                                        {{ $recentListing->title }}
                                    </a>
                                    <p class="truncate text-xs text-slate-500">
                                        @if ($recentListing->user)
                                            <a href="{{ route('admin.users.show', $recentListing->user) }}" class="hover:text-[#026B4A] hover:underline">{{ $recentListing->user->name }}</a>
                                            @if ($recentListing->user->isSuspended())
                                                <span class="ml-1 rounded-full bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">Suspended</span>
                                            @endif
                                        @else
                                            Unknown seller
                                        @endif
                                        &middot; {{ $recentListing->price }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold capitalize {{ match ($recentListing->status) {
                                    'available' => 'bg-[#D7F6E4] text-[#006B4F]',
                                    'sold' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-rose-100 text-rose-700',
                                } }}">
                                    {{ $recentListing->status }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-500">No listings yet.</p>
                @endif
            </div>

            {{-- Recent Reports --}}
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900">Recent Reports</h2>
                    <a href="{{ route('admin.reports.index', ['status' => 'all']) }}" class="text-xs font-semibold text-[#026B4A] hover:underline">View all</a>
                </div>

                @if ($recentReports->isNotEmpty())
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($recentReports as $recentReport)
                            <li class="flex items-start justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    @if ($recentReport->listing)
                                        <a
                                            href="{{ route('admin.listings.show', $recentReport->listing) }}"
                                            class="truncate text-sm font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                        >
                                            {{ $recentReport->listing->title }}
                                        </a>
                                    @else
                                        <span class="text-sm font-semibold text-slate-500">Deleted listing</span>
                                    @endif
                                    <p class="mt-0.5 line-clamp-1 text-xs text-slate-600">{{ $recentReport->reason }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">
                                        by
                                        @if ($recentReport->reporter)
                                            <a href="{{ route('admin.users.show', $recentReport->reporter) }}" class="hover:text-[#026B4A] hover:underline">{{ $recentReport->reporter->name }}</a>
                                        @else
                                            Unknown user
                                        @endif
                                        &middot; {{ $recentReport->created_at?->format('M j') }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold capitalize {{ match ($recentReport->status) {
                                    'open' => 'bg-amber-100 text-amber-800',
                                    'dismissed' => 'bg-slate-200 text-slate-700',
                                    default => 'bg-rose-100 text-rose-700',
                                } }}">
                                    {{ $recentReport->status }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-500">No reports yet.</p>
                @endif
            </div>

            {{-- Recent Removals --}}
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold tracking-tight text-slate-900">Recent Removals</h2>
                    <a href="{{ route('admin.listings.index', ['status' => 'removed']) }}" class="text-xs font-semibold text-[#026B4A] hover:underline">View all</a>
                </div>

                @if ($recentRemovals->isNotEmpty())
                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($recentRemovals as $removal)
                            <li class="py-3">
                                <div class="flex items-start justify-between gap-3">
                                    <a
                                        href="{{ route('admin.listings.show', $removal) }}"
                                        class="truncate text-sm font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                    >
                                        {{ $removal->title }}
                                    </a>
                                    <span class="shrink-0 text-[11px] text-slate-400 whitespace-nowrap">
                                        {{ $removal->removed_at?->format('M j, Y') }}
                                    </span>
                                </div>
                                <p class="mt-0.5 line-clamp-1 text-xs text-rose-700">
                                    {{ $removal->removed_reason ?: 'No reason recorded' }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-400">
                                    Removed by
                                    @if ($removal->removedBy)
                                        <a href="{{ route('admin.users.show', $removal->removedBy) }}" class="hover:text-[#026B4A] hover:underline">{{ $removal->removedBy->name }}</a>
                                    @else
                                        Unknown admin
                                    @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-500">No removed listings yet.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
