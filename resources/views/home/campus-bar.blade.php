<section class="mx-auto max-w-6xl px-4 pt-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200/70 bg-white/90 px-4 py-6 shadow-2xs sm:px-6 lg:px-8">
        <p class="text-center text-[11px] font-semibold tracking-[0.2em] text-slate-400 uppercase">
            On your campus
        </p>

        @php
            $campuses = [
                ['code' => 'RUPP', 'title' => 'Royal University Of Phnom Penh','image' => 'RUPP.jpg'],
                ['code' => 'ITC', 'title' => 'Institute Of Technology Of Cambodia','image' => 'ITC.png'],
                ['code' => 'NUM', 'title' => 'National University Of Management','image' => 'NUM.png'],
                ['code' => 'AUPP', 'title' => 'American University Of Phnom Penh','image' => 'AUPP.png'],
                ['code' => 'CADT', 'title' => 'Cambodian Academy Of Digital Technology','image' => 'CADT.png'],
            ];
        @endphp

        <div data-campus-marquee class="relative mt-4 overflow-hidden">
            <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-white/95 to-transparent sm:w-16"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-white/95 to-transparent sm:w-16"></div>

            <div data-campus-track class="flex w-max items-center will-change-transform">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div
                        data-campus-set
                        @if ($copy === 1) aria-hidden="true" @endif
                        class="flex shrink-0 items-center gap-3 pr-3 sm:gap-4 sm:pr-4"
                    >
                        @foreach ($campuses as $campus)
                            <div class="inline-flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-xl border border-slate-200/90 bg-white px-3.5 py-2 shadow-2xs">
                                <img
                                    src="{{ asset('images/logo/'.$campus['image']) }}"
                                    alt="{{ $copy === 0 ? $campus['code'].' logo' : '' }}"
                                    class="h-7 w-7 shrink-0 rounded-full object-contain"
                                >
                                <div class="flex flex-col leading-tight">
                                    <span class="text-xs font-semibold text-slate-800">{{ $campus['code'] }}</span>
                                    <span class="text-[10px] font-medium text-slate-500">{{ $campus['title'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
