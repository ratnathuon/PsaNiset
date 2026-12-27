<section id="categories" class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Browse</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Shop by category</h2>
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

    @php
        $categories = [
            ['slug' => 'books', 'title' => 'Books & Study', 'subtitle' => 'Textbooks, guides, prep notes', 'icon' => 'book-open'],
            ['slug' => 'electronics', 'title' => 'Electronics', 'subtitle' => 'Laptops, calculators, audio', 'icon' => 'laptop'],
            ['slug' => 'dorm', 'title' => 'Dorm & Appliances', 'subtitle' => 'Cookers, fans, study desks', 'icon' => 'house'],
            ['slug' => 'clothing', 'title' => 'Clothing', 'subtitle' => 'Jackets, campus tees, bags', 'icon' => 'shirt'],
            ['slug' => 'sports', 'title' => 'Sports & Fitness', 'subtitle' => 'Rackets, gear, campus clubs', 'icon' => 'dumbbell'],
            ['slug' => 'notes', 'title' => 'Notes & Gear', 'subtitle' => 'Lab coats, stationery, kits', 'icon' => 'pencil'],
            ['slug' => 'freebies', 'title' => 'Freebies', 'subtitle' => 'Giveaways from graduating seniors', 'icon' => 'gift'],
        ];
    @endphp

    <div class="mt-6 grid grid-cols-2 gap-3.5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7">
        @foreach ($categories as $category)
            <button
                type="button"
                data-category-filter="{{ $category['slug'] }}"
                class="group flex flex-col items-start rounded-2xl border border-slate-200/80 bg-white p-4 text-left shadow-2xs transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-sm"
            >
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-[#026B4A] transition group-hover:bg-[#026B4A] group-hover:text-white">
                    <x-dynamic-component :component="'lucide-' . $category['icon']" class="h-4 w-4" aria-hidden="true" />
                </span>
                <span class="mt-3 text-xs font-semibold text-slate-900">{{ $category['title'] }}</span>
                <span class="mt-1 line-clamp-2 text-[11px] leading-snug text-slate-500">{{ $category['subtitle'] }}</span>
            </button>
        @endforeach
    </div>
</section>
