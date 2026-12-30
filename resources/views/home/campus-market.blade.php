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
        $items = [
            [
                'title' => 'Calculus Early Transcendentals',
                'price' => '$8',
                'badge' => 'Sale',
                'campus' => 'RUPP Campus',
                'category' => 'books',
                'image' => asset('images/item-calculus.jpg'),
            ],
            [
                'title' => 'Casio fx-991EX Scientific',
                'price' => '$9',
                'badge' => 'Sale',
                'campus' => 'ITC Campus',
                'category' => 'electronics',
                'image' => asset('images/item-calculator.jpg'),
            ],
            [
                'title' => 'Lenovo ThinkPad X1 Carbon',
                'price' => '$350',
                'badge' => 'Sale',
                'campus' => 'CADT Campus',
                'category' => 'electronics',
                'image' => asset('images/item-laptop.jpg'),
            ],
            [
                'title' => 'Badminton rackets pair',
                'price' => 'Swap',
                'badge' => 'Swap',
                'campus' => 'RUPP Campus',
                'category' => 'sports',
                'image' => asset('images/item-badminton.jpg'),
            ],
            [
                'title' => 'Rice cooker 1L',
                'price' => '$7',
                'badge' => 'Sale',
                'campus' => 'NUM Campus',
                'category' => 'dorm',
                'image' => asset('images/item-rice-cooker.jpg'),
            ],
            [
                'title' => 'Advance Study Books Set',
                'price' => '$5',
                'badge' => 'Sale',
                'campus' => 'ITC Campus',
                'category' => 'books',
                'image' => asset('images/item-study-books.jpg'),
            ],
            [
                'title' => 'Denim jacket size L',
                'price' => '$6',
                'badge' => 'Sale',
                'campus' => 'Norton Campus',
                'category' => 'clothing',
                'image' => asset('images/item-denim-jacket.jpg'),
            ],
            [
                'title' => 'Wireless headphones',
                'price' => 'Swap',
                'badge' => 'Swap',
                'campus' => 'AUPP Campus',
                'category' => 'electronics',
                'image' => asset('images/item-headphones.jpg'),
            ],
        ];
    @endphp

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($items as $item)
            <x-item-card
                :title="$item['title']"
                :price="$item['price']"
                :badge="$item['badge']"
                :campus="$item['campus']"
                :category="$item['category']"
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
