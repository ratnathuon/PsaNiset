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
                    Student verification is reviewed before trading. Arrange a public campus meetup and confirm the order in PsaNisit after handover.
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
                    ['title' => 'Inspect before handover', 'body' => 'Check the item in person and agree on payment or swap details before confirming the handover in your order.', 'icon' => 'eye'],
                    ['title' => 'Contact the seller directly', 'body' => 'Use the seller’s public Telegram contact when available, then agree on a public campus meetup.', 'icon' => 'message-square'],
                    ['title' => 'Use a public meetup point', 'body' => 'Meet during the day in a busy campus location. Do not share payment credentials or verification codes.', 'icon' => 'map-pin'],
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

</section>
