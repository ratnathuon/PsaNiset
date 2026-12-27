<section id="safety" class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
    <div class="rounded-3xl bg-[#023C2E] p-7 text-white shadow-sm sm:p-10">
        <div class="grid items-center gap-8 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-emerald-300">
                    <x-lucide-shield-check class="h-5 w-5" aria-hidden="true" />
                </span>

                <h2 class="mt-5 text-2xl font-bold tracking-tight sm:text-3xl">
                    Trade smart, stay safe
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-emerald-100/85">
                    Every listing and conversation on PsaNisit is built around verified students and safe daytime campus meetups.
                </p>

                <a
                    href="#faq"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#8DE2B6] px-5 py-2.5 text-xs font-semibold text-[#00392A] transition hover:bg-emerald-200 sm:text-sm"
                >
                    <span>Safety guide</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @php
                $tips = [
                    ['title' => 'Meet on campus in public', 'body' => 'Choose busy spots like campus libraries, student halls, or main gates during daylight hours.', 'icon' => 'map-pin'],
                    ['title' => 'Inspect before you pay', 'body' => 'Check books, chargers, and electronics thoroughly in person before transferring cash or ABA.', 'icon' => 'eye'],
                    ['title' => 'Chat only on PsaNisit', 'body' => 'Keep messages and pickup agreements inside the platform so moderation can help if needed.', 'icon' => 'message-square'],
                    ['title' => 'Report suspicious activity', 'body' => 'Flag misleading listings or unverified behavior in one tap so campus moderators can review quickly.', 'icon' => 'flag'],
                ];
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-8">
                @foreach ($tips as $tip)
                    <div class="rounded-2xl border border-emerald-200/15 bg-white/5 p-5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-emerald-300">
                            <x-dynamic-component :component="'lucide-' . $tip['icon']" class="h-4 w-4" aria-hidden="true" />
                        </span>
                        <h3 class="mt-3 text-sm font-semibold text-white">{{ $tip['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-emerald-100/80">{{ $tip['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div data-trust-stats class="mt-8 grid gap-6 border-b border-slate-200/80 pb-8 text-center sm:grid-cols-3">
        <div class="flex flex-col items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-[#026B4A]">
                <x-lucide-shield-check class="h-4 w-4" aria-hidden="true" />
            </span>
            <p
                data-stat-counter
                data-count-from="0"
                data-count-to="1200"
                data-suffix="+"
                class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums sm:text-3xl"
            >
                1,200+
            </p>
            <p class="text-xs font-semibold text-slate-700">Verified student accounts</p>
        </div>

        <div class="flex flex-col items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-[#026B4A]">
                <x-lucide-circle-dollar-sign class="h-4 w-4" aria-hidden="true" />
            </span>
            <p
                data-stat-counter
                data-count-from="100"
                data-count-to="1.5"
                data-suffix="%"
                class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums sm:text-3xl"
            >
                1.5%
            </p>
            <p class="text-xs font-semibold text-slate-700">1.5% service fees</p>
        </div>

        <div class="flex flex-col items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-[#026B4A]">
                <x-lucide-graduation-cap class="h-4 w-4" aria-hidden="true" />
            </span>
            <p
                data-stat-counter
                data-count-from="0"
                data-count-to="10"
                data-suffix="+"
                class="text-2xl font-bold tracking-tight text-slate-900 tabular-nums sm:text-3xl"
            >
                10+
            </p>
            <p class="text-xs font-semibold text-slate-700">Built for Cambodian campuses</p>
        </div>
    </div>
</section>
