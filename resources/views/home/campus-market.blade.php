<section id="campus-market" class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Just listed</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">On the campus market</h2>
        </div>

        <a
            href="#campus-market"
            data-reset-filters
            class="inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A] transition hover:text-[#003C2D] sm:text-sm"
        >
            <span>View all</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <div
        data-filter-status
        class="mt-4 hidden items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-2.5 text-xs text-[#003C2D]"
    >
        <span data-filter-status-text class="font-medium"></span>
        <button
            type="button"
            data-reset-filters
            class="font-semibold underline underline-offset-2 hover:text-[#026B4A]"
        >
            Clear
        </button>
    </div>

    @php
        $items = \App\Models\Listing::query()
            ->active()
            ->where('type', '!=', 'free')
            ->latest('id')
            ->take(8)
            ->get()
            ->map(fn (\App\Models\Listing $listing): array => $listing->toMarketplaceArray(0));
    @endphp

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($items as $item)
            <x-item-card
                :title="$item['title']"
                :price="$item['price']"
                :badge="$item['badge']"
                :campus="$item['campus']"
                :category="$item['category']"
                :href="route('marketplace.show', $item['slug'])"
                :image="$item['image']"
            />
        @endforeach
    </div>

    <div
        data-market-empty
        class="mt-6 hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center"
    >
        <p class="text-sm font-semibold text-slate-800">No matching campus listings found</p>
        <p class="mt-1 text-xs text-slate-500">Try clearing your search or choosing another campus filter.</p>
        <button
            type="button"
            data-reset-filters
            class="mt-4 inline-flex items-center rounded-full bg-[#026B4A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B]"
        >
            Show all items
        </button>
    </div>
</section>
