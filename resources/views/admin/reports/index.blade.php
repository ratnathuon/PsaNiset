@extends('layouts.app')

@section('title', 'Reports Queue — Admin — PsaNisit')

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
                        Reports Queue
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Review user-submitted listing reports, dismiss false alarms, or remove violating listings.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EFF4FD] px-3.5 py-1.5 text-xs font-semibold text-slate-700 tabular-nums">
                    <x-lucide-flag class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>{{ $counts['open'] }} open</span>
                </span>
            </div>

            {{-- Status Tabs --}}
            <div class="mt-6 flex flex-wrap items-center gap-2 border-b border-slate-200/80 pb-5">
                @foreach ([
                    'open' => 'Open',
                    'dismissed' => 'Dismissed',
                    'actioned' => 'Actioned',
                    'all' => 'All',
                ] as $tabKey => $tabLabel)
                    <a
                        href="{{ route('admin.reports.index', ['status' => $tabKey]) }}"
                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $status === $tabKey ? 'bg-[#026B4A] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:border-emerald-300 hover:text-[#026B4A]' }}"
                    >
                        <span>{{ $tabLabel }}</span>
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] tabular-nums {{ $status === $tabKey ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $counts[$tabKey] }}
                        </span>
                    </a>
                @endforeach
            </div>

            @if ($reports->isNotEmpty())
                <div class="mt-6 space-y-4">
                    @foreach ($reports as $report)
                        <article class="rounded-2xl border border-slate-200/80 bg-[#F8FAFF] p-5">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ match ($report->status) {
                                            'open' => 'bg-amber-100 text-amber-800',
                                            'dismissed' => 'bg-slate-200 text-slate-700',
                                            default => 'bg-rose-100 text-rose-700',
                                        } }}">
                                            {{ $report->status }}
                                        </span>

                                        @if ($report->listing)
                                            <a
                                                href="{{ route('admin.listings.show', $report->listing) }}"
                                                class="text-sm font-bold text-slate-900 hover:text-[#026B4A] hover:underline"
                                            >
                                                {{ $report->listing->title }}
                                            </a>
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold capitalize {{ match ($report->listing->status) {
                                                'available' => 'bg-[#D7F6E4] text-[#006B4F]',
                                                'sold' => 'bg-amber-100 text-amber-800',
                                                default => 'bg-rose-100 text-rose-700',
                                            } }}">
                                                Listing: {{ $report->listing->status }}
                                            </span>
                                        @else
                                            <span class="text-sm font-bold text-slate-500">Deleted listing</span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-500">
                                        Reported by
                                        @if ($report->reporter)
                                            <a href="{{ route('admin.users.show', $report->reporter) }}" class="font-semibold text-slate-700 hover:text-[#026B4A] hover:underline">{{ $report->reporter->name }}</a>
                                        @else
                                            <span class="font-semibold text-slate-700">Unknown user</span>
                                        @endif
                                        &middot; {{ $report->created_at?->format('M j, Y g:i A') }}
                                        @if ($report->listing?->user)
                                            &middot; Seller:
                                            <a href="{{ route('admin.users.show', $report->listing->user) }}" class="font-semibold text-slate-700 hover:text-[#026B4A] hover:underline">{{ $report->listing->user->name }}</a>
                                            @if ($report->listing->user->isSuspended())
                                                <span class="ml-1 rounded-full bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">Suspended</span>
                                            @endif
                                        @endif
                                    </p>

                                    <p class="mt-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 text-sm text-slate-700">
                                        {{ $report->reason }}
                                    </p>
                                </div>
                            </div>

                            @if ($report->status === \App\Models\Report::STATUS_OPEN)
                                <div class="mt-4 grid gap-4 border-t border-slate-200/80 pt-4 md:grid-cols-2">
                                    <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}" class="space-y-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="dismiss-note-{{ $report->id }}" class="block text-xs font-bold text-slate-700">
                                            Dismiss note (optional)
                                        </label>
                                        <input
                                            id="dismiss-note-{{ $report->id }}"
                                            type="text"
                                            name="resolution_note"
                                            maxlength="500"
                                            placeholder="Optional note..."
                                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 focus:border-[#026B4A] focus:outline-none"
                                        >
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                        >
                                            Dismiss report
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.reports.remove-listing', $report) }}" class="space-y-2">
                                        @csrf
                                        @method('PATCH')
                                        @if ($report->listing && $report->listing->status === \App\Models\Listing::STATUS_REMOVED)
                                            <p class="text-xs font-semibold text-rose-700">
                                                This listing is already removed. Closing this report will not alter the listing's removal details.
                                            </p>
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                            >
                                                Close report (already removed)
                                            </button>
                                        @else
                                            <label for="remove-reason-{{ $report->id }}" class="block text-xs font-bold text-slate-700">
                                                Removal reason
                                            </label>
                                            <input
                                                id="remove-reason-{{ $report->id }}"
                                                type="text"
                                                name="reason"
                                                required
                                                maxlength="500"
                                                value="{{ $report->reason }}"
                                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 focus:border-rose-400 focus:outline-none"
                                            >
                                            <button
                                                type="submit"
                                                class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-4 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                            >
                                                Remove listing
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            @else
                                <div class="mt-3 border-t border-slate-200/80 pt-3 text-xs text-slate-500">
                                    Reviewed by <span class="font-semibold text-slate-700">{{ $report->reviewedBy?->name ?? 'Unknown admin' }}</span>
                                    @if ($report->reviewed_at)
                                        on {{ $report->reviewed_at->format('M j, Y g:i A') }}
                                    @endif
                                    @if ($report->resolution_note)
                                        &middot; Note: <span class="text-slate-700">{{ $report->resolution_note }}</span>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                @if ($reports->hasPages())
                    <div class="mt-6 border-t border-slate-200/80 pt-5">
                        {{ $reports->links() }}
                    </div>
                @endif
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-[#026B4A]">
                        <x-lucide-check-circle-2 class="h-5 w-5" aria-hidden="true" />
                    </span>
                    <h2 class="mt-3 text-sm font-bold text-slate-900">No {{ $status === 'all' ? '' : $status.' ' }}reports</h2>
                    <p class="mt-1 text-xs text-slate-500">The reports queue is clear for this filter.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
