<section id="free-items" class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
    <div class="rounded-3xl bg-[#D7F6E4] p-6 sm:p-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Giving back</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Discover free items</h2>
            </div>

            <a
                href="#free-items"
                class="inline-flex items-center gap-1 text-xs font-semibold text-[#026B4A] transition hover:text-[#003C2D] sm:text-sm"
            >
                <span>View all</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @php
            $freeItems = \App\Models\Listing::query()
                ->active()
                ->where('type', 'free')
                ->latest('id')
                ->take(4)
                ->get()
                ->map(fn (\App\Models\Listing $listing): array => $listing->toMarketplaceArray(0));
        @endphp

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($freeItems as $item)
                <x-item-card
                    :title="$item['title']"
                    :price="$item['price']"
                    :badge="$item['badge']"
                    :campus="$item['campus']"
                    :href="route('marketplace.show', $item['slug'])"
                    :image="$item['image']"
                    :filterable="false"
                />
            @endforeach
        </div>
    </div>
</section>
