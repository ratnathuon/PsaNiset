<section id="verify-student" class="mx-auto max-w-6xl px-4 pt-10 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Campus highlights</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Student essentials &amp; perks</h2>
        </div>
    </div>

    <div
        data-banner-carousel
        class="relative mt-5 overflow-hidden rounded-3xl bg-[#003C2D] px-6 py-8 text-white shadow-sm sm:px-10 sm:py-10"
    >
        @php
            $slides = [
                [
                    'eyebrow' => 'Student verification',
                    'title' => 'Verify your school email',
                    'description' => 'Confirm access to your school inbox. Student identity is reviewed separately before trading features are unlocked.',
                    'cta' => 'Learn about verification',
                    'href' => '#safety',
                ],
                [
                    'eyebrow' => 'Campus handover',
                    'title' => 'Meet safely on campus',
                    'description' => 'Arrange quick exchanges at libraries, student hubs, and cafeterias during daytime hours.',
                    'cta' => 'Read safety tips',
                    'href' => '#safety',
                ],
                [
                    'eyebrow' => 'Campus marketplace',
                    'title' => 'List essentials for your campus',
                    'description' => 'Share textbooks, calculators, and dorm essentials with students at your university.',
                    'cta' => 'Start listing',
                    'href' => route('my.listings.create'),
                ],
            ];
        @endphp

        <div data-banner-stage class="relative max-w-xl">
            @foreach ($slides as $index => $slide)
                <div data-banner-slide class="{{ $index === 0 ? '' : 'hidden' }} will-change-transform">
                    <p class="text-[11px] font-semibold tracking-[0.18em] text-emerald-300 uppercase">
                        {{ $slide['eyebrow'] }}
                    </p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $slide['title'] }}
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/90">
                        {{ $slide['description'] }}
                    </p>
                    <a
                        href="{{ $slide['href'] }}"
                        class="mt-6 inline-flex items-center rounded-full bg-white px-5 py-2.5 text-xs font-semibold text-[#003C2D] shadow-xs transition hover:bg-emerald-50 sm:text-sm"
                    >
                        {{ $slide['cta'] }}
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end sm:mt-0 sm:block">
            <div class="inline-flex items-center gap-2 rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-xs sm:absolute sm:right-6 sm:bottom-6">
                <button
                    type="button"
                    data-banner-prev
                    aria-label="Previous slide"
                    class="flex h-6 w-6 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
                >
                    <x-lucide-chevron-left class="h-3.5 w-3.5" aria-hidden="true" />
                </button>
                <span data-banner-counter class="min-w-[2.2rem] text-center tabular-nums">1 / 3</span>
                <button
                    type="button"
                    data-banner-next
                    aria-label="Next slide"
                    class="flex h-6 w-6 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
                >
                    <x-lucide-chevron-right class="h-3.5 w-3.5" aria-hidden="true" />
                </button>
            </div>
        </div>
    </div>
</section>
