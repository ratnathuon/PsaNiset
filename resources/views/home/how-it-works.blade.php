<section id="how-it-works" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 lg:px-8">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">How it works</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">How a deal works</h2>
    </div>

    @php
        $steps = [
            ['step' => 'Step 01', 'title' => 'Available', 'description' => 'Browse verified student listings on your campus by price, swap, or free.', 'icon' => 'tag'],
            ['step' => 'Step 02', 'title' => 'Request', 'description' => 'Send a quick offer, swap proposal, or pickup request directly in app.', 'icon' => 'send'],
            ['step' => 'Step 03', 'title' => 'Reserved', 'description' => 'Seller accepts and holds the item for you with a clear campus pickup slot.', 'icon' => 'bookmark'],
            ['step' => 'Step 04', 'title' => 'Meet up', 'description' => 'Meet at a public campus spot during the day to inspect the item in person.', 'icon' => 'users'],
            ['step' => 'Step 05', 'title' => 'Completed', 'description' => 'Pay cash or ABA in person, confirm the handover, and rate your peer.', 'icon' => 'check'],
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

    <div data-home-handover class="mt-10 grid items-center gap-6 overflow-hidden rounded-3xl border border-emerald-100 bg-[#F0F7F1] p-5 sm:p-8 lg:grid-cols-2">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">The final step</p>
            <h3 class="mt-2 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">A friendly, in-person handover</h3>
            <p class="mt-2 max-w-lg text-sm leading-relaxed text-slate-600">
                Meet on campus, check the item together, and complete the exchange face to face.
            </p>
        </div>
        <div class="flex justify-center rounded-2xl bg-white px-3">
            <img
                data-home-handover-image
                src="{{ asset('images/handover-cartoon.jpg') }}"
                alt="Two students handing over books on campus"
                class="h-auto w-full max-w-sm object-contain"
            >
        </div>
    </div>
</section>
