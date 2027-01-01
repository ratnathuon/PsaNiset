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
            $freeItems = [
                [
                    'title' => 'Mini Desk Fan (USB)',
                    'price' => 'Free',
                    'badge' => 'Free',
                    'campus' => 'RUPP Campus',
                    'image' => asset('images/item-desk-fan.jpg'),
                ],
                [
                    'title' => 'General Edu Books Bundle',
                    'price' => 'Free',
                    'badge' => 'Free',
                    'campus' => 'NUM Campus',
                    'image' => asset('images/item-free-books.jpg'),
                ],
                [
                    'title' => 'Foldable study table',
                    'price' => 'Free',
                    'badge' => 'Free',
                    'campus' => 'ITC Campus',
                    'image' => asset('images/item-study-table.jpg'),
                ],
            ];
        @endphp

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($freeItems as $item)
                <x-item-card
                    :title="$item['title']"
                    :price="$item['price']"
                    :badge="$item['badge']"
                    :campus="$item['campus']"
                    :image="$item['image']"
                    :filterable="false"
                />
            @endforeach
        </div>
    </div>
</section>
