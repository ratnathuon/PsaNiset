<section id="how-it-works" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 lg:px-8">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">How it works</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">How a deal works</h2>
    </div>

    @php
        $steps = [
            ['step' => 'Step 01', 'title' => 'Available', 'description' => 'Browse campus listings by price, swap, or free.', 'icon' => 'tag'],
            ['step' => 'Step 02', 'title' => 'Contact seller', 'description' => 'Use the seller’s public Telegram contact when available, or request a reservation for listed items.', 'icon' => 'send'],
            ['step' => 'Step 03', 'title' => 'Reserved', 'description' => 'Seller accepts and holds the item for you with a clear campus pickup slot.', 'icon' => 'bookmark'],
            ['step' => 'Step 04', 'title' => 'Meet up', 'description' => 'Meet at a public campus spot during the day to inspect the item in person.', 'icon' => 'users'],
            ['step' => 'Step 05', 'title' => 'Completed', 'description' => 'Agree on payment or swap details and confirm the handover in the order. Both students must confirm.', 'icon' => 'check'],
        ];
    @endphp

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($steps as $item)
            <div class="flex flex-col items-start">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#026B4A] text-white shadow-2xs">
                    <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-4 w-4" aria-hidden="true" />
                </span>
                <span class="mt-4 text-[10px] font-semibold tracking-[0.16em] text-slate-400 uppercase">{{ $item['step'] }}</span>
                <h3 class="mt-1 text-sm font-bold text-slate-900">{{ $item['title'] }}</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $item['description'] }}</p>
            </div>
        @endforeach
    </div>
</section>
