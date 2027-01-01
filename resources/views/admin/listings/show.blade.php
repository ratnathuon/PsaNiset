@extends('layouts.app')

@section('title', $listing->title.' — Admin Listings — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a
                    href="{{ route('admin.listings.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#026B4A]"
                >
                    <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                    <span>Back to Listings</span>
                </a>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($listing->status === \App\Models\Listing::STATUS_ACTIVE && $listing->user && ! $listing->user->isSuspended())
                        <a
                            href="{{ route('marketplace.show', $listing->slug) }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            <span>View live page</span>
                        </a>
                    @endif

                    <a
                        href="{{ route('admin.listings.edit', $listing) }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#026B4A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B]"
                    >
                        <span>Edit listing</span>
                    </a>
                </div>
            </div>

            @if ($listing->status === \App\Models\Listing::STATUS_REMOVED)
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-900">
                    <p class="font-bold">This listing is removed</p>
                    <p class="mt-1 text-xs leading-relaxed text-rose-800 sm:text-sm">
                        <span class="font-semibold">Reason:</span> {{ $listing->removed_reason ?: 'No reason recorded.' }}
                    </p>
                    <p class="mt-1 text-xs text-rose-700">
                        Removed by <span class="font-semibold">{{ $listing->removedBy?->name ?? 'Unknown admin' }}</span>
                        @if ($listing->removed_at)
                            on {{ $listing->removed_at->format('M j, Y g:i A') }}
                        @endif
                        @if ($listing->previous_status)
                            &middot; Previous status: <span class="font-semibold capitalize">{{ $listing->previous_status }}</span>
                        @endif
                    </p>
                </div>
            @endif

            <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-[#EAF6F0]">
                        <img
                            src="{{ $listing->photos->first()?->url() ?? asset('images/hero-campus.jpg') }}"
                            alt="{{ $listing->title }}"
                            class="aspect-[4/3] w-full object-cover"
                        >
                    </div>
                </div>

                <div class="space-y-4 lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ match ($listing->status) {
                            'available' => 'bg-[#D7F6E4] text-[#006B4F]',
                            'sold' => 'bg-amber-100 text-amber-800',
                            default => 'bg-rose-100 text-rose-700',
                        } }}">
                            {{ $listing->status }}
                        </span>
                        <span class="inline-flex rounded-full bg-[#EFF4FD] px-2.5 py-0.5 text-[11px] font-semibold capitalize text-slate-700">
                            {{ $listing->type }}
                        </span>
                        <span class="inline-flex rounded-full bg-[#EFF4FD] px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                            {{ $categoryLabel }}
                        </span>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            {{ $listing->title }}
                        </h1>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $listing->listing_id }} &middot; Slug: <code>{{ $listing->slug }}</code>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-baseline gap-2.5">
                        <span class="text-3xl font-extrabold text-[#006B4F] tabular-nums">{{ $listing->price }}</span>
                        @if ($listing->retail_note)
                            <span class="text-xs text-slate-500">{{ $listing->retail_note }}</span>
                        @endif
                    </div>

                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ $listing->description ?: 'No description provided.' }}
                    </p>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Campus</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $listing->campus }} ({{ $listing->campus_code }})</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Condition</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $listing->condition_detail ?: $listing->condition }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Pickup Spot</p>
                            <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $listing->pickup_spot ?: 'Not set' }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                            <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Seller</p>
                            @if ($listing->user)
                                <a
                                    href="{{ route('admin.users.show', $listing->user) }}"
                                    class="mt-1 inline-flex flex-wrap items-center gap-1.5 text-sm font-bold text-[#0F1B2D] hover:text-[#026B4A] hover:underline"
                                >
                                    <span>{{ $listing->user->name }}</span>
                                    @if ($listing->user->isSuspended())
                                        <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">Suspended</span>
                                    @endif
                                </a>
                            @else
                                <p class="mt-1 text-sm font-bold text-slate-500">Unknown</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Moderation Actions --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold tracking-tight text-slate-900">Moderation</h2>

            @if ($listing->status === \App\Models\Listing::STATUS_REMOVED)
                <p class="mt-1 text-sm text-slate-600">
                    Restoring this listing will return it to its previous status
                    (<span class="font-semibold capitalize">{{ $listing->previous_status ?: \App\Models\Listing::STATUS_ACTIVE }}</span>)
                    and clear the removal record.
                </p>

                <form method="POST" action="{{ route('admin.listings.restore', $listing) }}" class="mt-4">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                    >
                        Restore listing
                    </button>
                </form>
            @else
                <p class="mt-1 text-sm text-slate-600">
                    Removing this listing hides it from the marketplace and records your reason, account, and timestamp.
                </p>

                <form method="POST" action="{{ route('admin.listings.remove', $listing) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="remove-reason" class="block text-xs font-bold text-slate-700">
                            Removal reason
                        </label>
                        <textarea
                            id="remove-reason"
                            name="reason"
                            rows="3"
                            required
                            maxlength="500"
                            placeholder="Explain why this listing is being removed..."
                            class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-rose-400 focus:outline-none"
                        >{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-5 py-2.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 sm:text-sm"
                    >
                        Remove listing
                    </button>
                </form>
            @endif
        </div>
    </section>
@endsection
