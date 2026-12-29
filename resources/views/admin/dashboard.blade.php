@extends('layouts.app')

@section('title', 'Admin Dashboard — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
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
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">
                        Signed in as <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span> ({{ auth()->user()->email }}).
                        This placeholder confirms admin access control is active.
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

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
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
    </section>
@endsection
