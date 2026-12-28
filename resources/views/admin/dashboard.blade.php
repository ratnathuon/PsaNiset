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
        </div>
    </section>
@endsection
