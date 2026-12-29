<section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Why PsaNisit</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Better than a Facebook group</h2>
    </div>

    @php
        $benefits = [
            ['title' => 'Organized', 'description' => 'Filter instantly by campus, category, price, swap, or free items without scrolling messy feeds.', 'icon' => 'layout-grid'],
            ['title' => 'Student focused', 'description' => 'School details and a manual student review support a campus-focused marketplace.', 'icon' => 'user-check'],
            ['title' => 'Honest listings', 'description' => 'Structured condition tags, real campus locations, and clear pricing prevent guesswork.', 'icon' => 'star'],
            ['title' => 'Clear handover', 'description' => 'Reservation status and two-party handover confirmation make the order state visible to both students.', 'icon' => 'shield'],
        ];
    @endphp

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($benefits as $benefit)
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-[#026B4A]">
                    <x-dynamic-component :component="'lucide-' . $benefit['icon']" class="h-4 w-4" aria-hidden="true" />
                </span>
                <h3 class="mt-4 text-sm font-bold text-slate-900">{{ $benefit['title'] }}</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">{{ $benefit['description'] }}</p>
            </div>
        @endforeach
    </div>
</section>
