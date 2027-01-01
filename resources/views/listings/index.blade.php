@extends('layouts.app')

@section('title', 'My Listings - PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-[0.16em] text-[#026B4A] uppercase">Seller dashboard</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">My Listings</h1>
                <p class="mt-2 text-sm text-slate-600">Manage what you have posted to the campus marketplace.</p>
            </div>
            <a
                href="{{ route('my.listings.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#026B4A] px-5 py-2.5 text-sm font-bold text-white shadow-xs transition hover:bg-[#02553B]"
            >
                <x-lucide-plus class="h-4 w-4" aria-hidden="true" />
                Create listing
            </a>
        </div>

        <nav aria-label="Filter listings by status" class="mt-7 flex flex-wrap gap-2 border-b border-slate-200 pb-4">
            @foreach ($statuses as $value => $label)
                <a
                    href="{{ route('my.listings.index', $value === 'all' ? [] : ['status' => $value]) }}"
                    @if ($status === $value) aria-current="page" @endif
                    class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $status === $value ? 'bg-[#006B4F] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-emerald-300 hover:text-[#006B4F]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($listings->isEmpty())
            <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-[#026B4A]">
                    <x-lucide-package-open class="h-5 w-5" aria-hidden="true" />
                </span>
                @if ($status === 'all')
                    <h2 class="mt-4 text-lg font-bold text-slate-900">You haven't created a listing yet</h2>
                    <p class="mt-1 text-sm text-slate-500">Post an item to pass useful things on to students at your campus.</p>
                    <a
                        href="{{ route('my.listings.create') }}"
                        class="mt-5 inline-flex items-center rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#02553B]"
                    >
                        Create a listing
                    </a>
                @else
                    <h2 class="mt-4 text-lg font-bold text-slate-900">No {{ strtolower($statuses[$status]) }} listings</h2>
                    <p class="mt-1 text-sm text-slate-500">Listings in this section will appear here when they match this status.</p>
                    <a
                        href="{{ route('my.listings.index') }}"
                        class="mt-5 inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-[#026B4F]"
                    >
                        View all listings
                    </a>
                @endif
            </div>
        @else
            <div class="mt-5 space-y-3">
                @foreach ($listings as $listing)
                    @php
                        $photoUrl = $listing->photos->first()?->url() ?? asset('images/hero-campus.jpg');
                        $priceLabel = match ($listing->type) {
                            'free' => 'Free',
                            'swap' => 'Swap',
                            default => $listing->currency === 'KHR'
                                ? '៛'.number_format($listing->price_minor ?? 0)
                                : '$'.number_format(($listing->price_minor ?? 0) / 100, ($listing->price_minor ?? 0) % 100 === 0 ? 0 : 2),
                        };
                        $statusClass = match ($listing->status) {
                            'available' => 'bg-emerald-50 text-emerald-800',
                            'reserved' => 'bg-blue-50 text-blue-800',
                            'draft' => 'bg-amber-50 text-amber-800',
                            'sold' => 'bg-slate-100 text-slate-700',
                            default => 'bg-rose-50 text-rose-700',
                        };
                    @endphp

                    <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:flex-row sm:items-center">
                        <img src="{{ $photoUrl }}" alt="{{ $listing->title }}" class="h-24 w-full rounded-xl bg-slate-100 object-cover sm:w-32">

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="truncate text-base font-bold text-slate-900">{{ $listing->title }}</h2>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase {{ $statusClass }}">{{ $listing->status === 'archived' ? 'Deleted' : $listing->status }}</span>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-[#006B4F]">{{ $priceLabel }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $listing->campus }} · {{ $listing->condition }} · Updated {{ $listing->updated_at->diffForHumans() }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                            @if (in_array($listing->status, ['available', 'draft'], true))
                                <a
                                    href="{{ route('my.listings.edit', $listing) }}"
                                    class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-[#006B4F]"
                                >
                                    Edit
                                </a>
                            @endif

                            @if ($listing->status === 'available')
                                <form method="POST" action="{{ route('my.listings.sold', $listing) }}" onsubmit="return confirm('Mark this listing as sold?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400">
                                        Mark sold
                                    </button>
                                </form>
                            @endif

                            @if (in_array($listing->status, ['available', 'draft'], true))
                                <form method="POST" action="{{ route('my.listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing? It will be removed from the marketplace and kept as deleted history.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                        Delete
                                    </button>
                                </form>
                            @endif

                            @if ($listing->status === 'available')
                                <a href="{{ route('marketplace.show', $listing->slug) }}" class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-[#006B4F] transition hover:bg-emerald-100">
                                    View listing
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $listings->links() }}
            </div>
        @endif
    </section>
@endsection
