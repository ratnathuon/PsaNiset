<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'PsaNisit — Student Account')</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/PsaNisitLogo.jpg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F0F4FF] text-slate-900 antialiased font-sans selection:bg-emerald-200 selection:text-emerald-950">
        <div class="min-h-screen lg:grid lg:grid-cols-12">
            {{-- Left Campus Brand Panel --}}
            <aside class="relative hidden overflow-hidden bg-[#003C2D] p-10 text-white lg:col-span-5 lg:flex lg:flex-col lg:justify-between xl:p-12">
                <img
                    src="{{ asset('images/hero-campus.jpg') }}"
                    alt="Cambodian university students on campus"
                    class="absolute inset-0 h-full w-full object-cover opacity-20"
                >
                <div class="absolute inset-0 bg-gradient-to-br from-[#003C2D]/95 via-[#023C2E]/90 to-[#026B4A]/80"></div>

                <div class="relative z-10">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('images/PsaNisitLogo.jpg') }}" alt="PsaNisit Logo" class="h-10 w-10 rounded-xl object-cover shadow-sm">
                        <span class="text-xl font-bold tracking-tight">PsaNisit</span>
                    </a>

                    <div class="mt-8 max-w-md">
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/25 bg-white/10 px-3.5 py-1 text-xs font-semibold text-emerald-200">
                            <span class="relative flex h-2 w-2 items-center justify-center" aria-hidden="true">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                                <span class="green-point-light relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            </span>
                            Cambodian Student Marketplace
                        </span>

                        <h1 class="mt-5 text-3xl font-bold tracking-tight text-white xl:text-4xl">
                            @yield('aside-heading', 'Buy, swap, and share on your campus.')
                        </h1>

                        <p class="mt-4 text-sm leading-relaxed text-emerald-100/85">
                            @yield('aside-description', 'Connect directly with verified university peers across Cambodia for textbooks, electronics, and dorm essentials with zero fees.')
                        </p>

                        <ul class="mt-6 space-y-3 text-sm text-emerald-50/90">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-300">
                                    <x-lucide-shield-check class="h-4 w-4" aria-hidden="true" />
                                </span>
                                <span>Verified student community using your university and school email</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-300">
                                    <x-lucide-graduation-cap class="h-4 w-4" aria-hidden="true" />
                                </span>
                                <span>Campus-first filtering for RUPP, ITC, NUM, AUPP, CADT, and more</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-emerald-300">
                                    <x-lucide-check-circle-2 class="h-4 w-4" aria-hidden="true" />
                                </span>
                                <span>Safe daytime meetups on campus with zero listing fees</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="relative z-10 my-5 flex items-center justify-center">
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute h-48 w-48 rounded-full bg-emerald-400/15 blur-3xl"
                    ></div>

                    <svg
                        data-auth-character
                        viewBox="0 0 320 340"
                        role="img"
                        aria-label="Animated student checking campus messages on her phone"
                        class="relative h-56 w-auto overflow-visible drop-shadow-md xl:h-64"
                    >
                        {{-- Ground Shadow --}}
                        <ellipse cx="132" cy="316" rx="76" ry="9" fill="#01241B" opacity="0.45" />

                        {{-- Lower Body: Coral-Red Wide-Leg Pants, Waistband, Ankles & Flats --}}
                        <path d="M96 176 H166 V183 H96 Z" fill="#351F19" />
                        <path
                            d="M96 182 H166 C172 204 176 232 178 296 H139 L131 218 L120 296 H82 C84 232 89 204 96 182 Z"
                            fill="#E14E3A"
                        />
                        <path d="M126 218 L131 218 L136 250 L129 224 Z" fill="#351F19" opacity="0.25" />
                        <path d="M131 218 L138 228 L139 242 Z" fill="#351F19" />

                        {{-- Left Ankle & Shoe --}}
                        <path d="M89 296 H109 L106 310 H84 Z" fill="#B55D37" />
                        <path d="M89 296 H109 L107 302 H87 Z" fill="#351F19" />
                        <path d="M84 307 Q95 305 106 309 L108 313 Q108 316 102 316 H68 Q65 316 66 313 Q68 310 75 309 Z" fill="#351F19" />

                        {{-- Right Ankle & Shoe --}}
                        <path d="M150 296 H170 L173 310 H152 Z" fill="#B55D37" />
                        <path d="M150 296 H170 L171 302 H151 Z" fill="#351F19" />
                        <path d="M152 309 Q163 305 173 307 L186 309 Q193 310 194 313 Q195 316 191 316 H156 Q150 316 150 313 Z" fill="#351F19" />

                        {{-- Upper Body (Breathing Group) --}}
                        <g data-auth-upper>
                            {{-- Left Arm Bent With Hand on Hip --}}
                            <path
                                d="M100 107 C82 108 66 122 57 136 C53 142 54 150 61 155 L93 176 L104 161 L80 144 L106 130 Z"
                                fill="#E5AA4C"
                            />
                            <path d="M90 138 L99 132 L98 143 Z" fill="#351F19" opacity="0.22" />
                            <path
                                d="M89 170 L105 162 L113 166 C117 168 117 174 112 176 L99 180 C93 182 88 176 89 170 Z"
                                fill="#B55D37"
                            />
                            <path d="M105 170 L113 170" stroke="#351F19" stroke-width="1.2" stroke-linecap="round" opacity="0.55" />
                            <path d="M104 173.5 L112 173.5" stroke="#351F19" stroke-width="1.2" stroke-linecap="round" opacity="0.55" />
                            <path d="M102 177 L110 176.5" stroke="#351F19" stroke-width="1.2" stroke-linecap="round" opacity="0.55" />

                            {{-- Golden-Yellow Sweater Torso --}}
                            <path
                                d="M99 104 Q130 98 164 106 C170 124 171 154 167 177 H96 C94 152 94 126 99 104 Z"
                                fill="#E5AA4C"
                            />
                            <path d="M98 106 Q130 100 164 107" fill="none" stroke="#351F19" stroke-width="1.5" opacity="0.18" />

                            {{-- Head & Hair (Tilting Group) --}}
                            <g data-auth-head>
                                {{-- Back Curly Hair Silhouette --}}
                                <path
                                    d="M96 96 C82 90 79 74 86 64 C80 51 89 35 103 34 C112 21 135 19 148 31 C163 31 174 44 171 58 C178 69 174 85 162 93 C158 103 145 108 134 106 C122 110 104 108 96 96 Z"
                                    fill="#351F19"
                                />

                                {{-- Neck --}}
                                <path d="M121 90 H141 L143 108 Q131 114 119 108 Z" fill="#B55D37" />
                                <path d="M121 90 Q131 99 141 90 L141 97 Q131 103 121 96 Z" fill="#351F19" opacity="0.28" />

                                {{-- Ears --}}
                                <ellipse cx="109" cy="72" rx="4.5" ry="6" fill="#B55D37" />
                                <ellipse cx="155" cy="71" rx="4.5" ry="6" fill="#B55D37" />

                                {{-- Face --}}
                                <path
                                    d="M111 63 C111 49 153 49 153 63 C153 84 146 95 132 95 C118 95 111 84 111 63 Z"
                                    fill="#B55D37"
                                />

                                {{-- Hair Bangs Framing Face --}}
                                <path
                                    d="M108 66 C108 46 122 39 135 42 C146 44 155 51 156 64 C150 56 142 52 135 52 C126 52 117 57 108 66 Z"
                                    fill="#351F19"
                                />

                                {{-- Eyebrows --}}
                                <path d="M119 64 Q124 61.5 128.5 64" fill="none" stroke="#351F19" stroke-width="2" stroke-linecap="round" />
                                <path d="M137 64 Q141.5 61.5 146 64" fill="none" stroke="#351F19" stroke-width="2" stroke-linecap="round" />

                                {{-- Eyes (Blinking Group) --}}
                                <g data-auth-eyes>
                                    <ellipse cx="124.5" cy="72" rx="2.3" ry="2.8" fill="#351F19" />
                                    <ellipse cx="141.5" cy="72" rx="2.3" ry="2.8" fill="#351F19" />
                                </g>

                                {{-- Cheeks, Nose & Smile --}}
                                <ellipse cx="117" cy="79" rx="4.5" ry="3.2" fill="#E15B4C" opacity="0.72" />
                                <ellipse cx="148" cy="79" rx="4.5" ry="3.2" fill="#E15B4C" opacity="0.72" />
                                <path d="M133 72 Q135 77 132 79" fill="none" stroke="#351F19" stroke-width="1.6" stroke-linecap="round" />
                                <path d="M128 84 Q133 88 139 83.5" fill="none" stroke="#351F19" stroke-width="1.8" stroke-linecap="round" />
                            </g>

                            {{-- Right Arm & Phone (Articulated Group) --}}
                            <g data-auth-phone-arm>
                                <path
                                    d="M158 109 C168 112 178 124 185 137 L207 118 L220 132 L191 158 C185 164 176 163 170 156 L154 134 Z"
                                    fill="#E5AA4C"
                                />
                                <path d="M156 124 L167 138 L161 143 Z" fill="#351F19" opacity="0.22" />
                                <path d="M174 148 L183 140 L185 151 Z" fill="#351F19" />

                                {{-- Hand & Phone --}}
                                <path d="M206 119 L217 110 L225 119 L216 128 Z" fill="#B55D37" />
                                <g transform="rotate(28 228 106)">
                                    <rect x="217" y="88" width="21" height="36" rx="3.5" fill="#F3EFEA" stroke="#E2DCD5" stroke-width="1.2" />
                                    <rect data-auth-phone-glow x="219.5" y="92" width="16" height="27" rx="2" fill="#A7F3D0" opacity="0.35" />
                                </g>

                                {{-- Fingers Wrapping Over Phone Edge --}}
                                <ellipse cx="229" cy="112" rx="5.5" ry="2.7" fill="#B55D37" transform="rotate(-16 229 112)" />
                                <ellipse cx="227" cy="117" rx="5.5" ry="2.7" fill="#B55D37" transform="rotate(-16 227 117)" />
                                <ellipse cx="225" cy="122" rx="5" ry="2.6" fill="#B55D37" transform="rotate(-16 225 122)" />
                                <path d="M214 114 Q218 106 223 111 L219 119 Z" fill="#B55D37" />
                            </g>
                        </g>

                        {{-- Floating Chat Bubble --}}
                        <g data-auth-bubble>
                            <rect x="216" y="42" width="84" height="42" rx="10" fill="#FFFFFF" />
                            <path d="M226 84 L214 96 L239 84 Z" fill="#FFFFFF" />
                            <circle data-auth-dot cx="240" cy="63" r="4" fill="#B8A99A" />
                            <circle data-auth-dot cx="258" cy="63" r="4" fill="#B8A99A" />
                            <circle data-auth-dot cx="276" cy="63" r="4" fill="#B8A99A" />
                        </g>
                    </svg>
                </div>

                @php
                    $campuses = [
                        ['code' => 'RUPP', 'image' => 'RUPP.jpg'],
                        ['code' => 'ITC', 'image' => 'ITC.png'],
                        ['code' => 'NUM', 'image' => 'NUM.png'],
                        ['code' => 'AUPP', 'image' => 'AUPP.png'],
                        ['code' => 'CADT', 'image' => 'CADT.png'],
                    ];
                @endphp

                <div class="relative z-10 border-t border-white/15 pt-6">
                    <p class="text-[11px] font-semibold tracking-[0.18em] text-emerald-200/80 uppercase">
                        Trusted across campuses
                    </p>
                    <div class="mt-3 flex flex-wrap items-center gap-2.5">
                        @foreach ($campuses as $campus)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-white backdrop-blur-xs">
                                <img
                                    src="{{ asset('images/logo/'.$campus['image']) }}"
                                    alt="{{ $campus['code'] }} logo"
                                    class="h-4 w-4 rounded-full object-contain"
                                >
                                <span>{{ $campus['code'] }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- Right Form Panel --}}
            <main class="flex flex-col justify-center px-4 py-8 sm:px-8 lg:col-span-7 lg:px-14">
                <div class="mx-auto w-full max-w-lg">
                    <div class="mb-6 flex items-center justify-between">
                        <a
                            href="{{ route('home') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 transition hover:text-[#026B4A]"
                        >
                            <x-lucide-arrow-left class="h-4 w-4" aria-hidden="true" />
                            <span>Back to PsaNisit</span>
                        </a>

                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 lg:hidden">
                            <img src="{{ asset('images/PsaNisitLogo.jpg') }}" alt="PsaNisit Logo" class="h-8 w-8 rounded-lg object-cover shadow-2xs">
                            <span class="text-base font-bold tracking-tight text-slate-900">PsaNisit</span>
                        </a>
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
