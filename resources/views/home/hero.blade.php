<section data-home-hero class="mx-auto max-w-6xl px-4 pt-6 pb-2 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-[#02261D] shadow-sm">
        <img
            data-home-hero-image
            src="{{ asset('images/hero-campus.jpg') }}"
            alt="Cambodian university students studying on campus"
            class="absolute inset-0 h-full w-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#02261D]/92 via-[#033226]/75 to-[#033226]/35"></div>

        <div class="relative px-6 py-12 sm:px-10 sm:py-16 lg:px-12 lg:py-20">
        <div class="max-w-2xl">
            <span data-hero-intro class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1 text-xs font-semibold text-[#023C2E] shadow-xs">
                <span class="relative flex h-2 w-2 items-center justify-center" aria-hidden="true">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="green-point-light relative inline-flex h-1.5 w-1.5 rounded-full bg-[#026B4A]"></span>
                </span>
                Built for Cambodian students
            </span>

            <h1 data-hero-intro class="mt-5 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                PsaNisit
            </h1>

            <p data-hero-intro class="mt-4 max-w-xl text-sm leading-relaxed text-emerald-50/90 sm:text-base">
                Buy, sell, swap, or give away textbooks, electronics, and dorm essentials with verified students on your campus.
            </p>

            <form
                data-hero-intro
                data-hero-search-form
                class="mt-7 flex max-w-2xl flex-col gap-2 rounded-2xl bg-white p-2 shadow-lg sm:flex-row sm:items-center sm:rounded-full"
            >
                <div class="flex flex-1 items-center gap-2.5 pl-3">
                    <x-lucide-search class="h-4 w-4 shrink-0 text-slate-400" aria-hidden="true" />
                    <input
                        type="search"
                        data-hero-search-input
                        aria-label="Search campus listings"
                        placeholder="Search textbooks, calculators, dorm..."
                        class="w-full bg-transparent py-1.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"
                    >
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-200 pt-2 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-2">
                    <label for="hero-campus-select" class="sr-only">Select campus</label>
                    <select
                        id="hero-campus-select"
                        data-hero-campus-select
                        class="rounded-full bg-transparent px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-none sm:text-sm"
                    >
                        <option value="all">All campuses</option>
                        <option value="RUPP">RUPP</option>
                        <option value="ITC">ITC</option>
                        <option value="NUM">NUM</option>
                        <option value="AUPP">AUPP</option>
                        <option value="CADT">CADT</option>
                        <option value="Norton">Norton</option>
                    </select>

                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#036B4A] px-5 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                    >
                        Search
                    </button>
                </div>
            </form>

            <div data-hero-intro class="mt-4 flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    data-quick-filter="free"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-medium text-slate-800 shadow-xs transition hover:bg-white"
                >
                    <x-lucide-gift class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>Free items</span>
                </button>

                <button
                    type="button"
                    data-quick-filter="books"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-medium text-slate-800 shadow-xs transition hover:bg-white"
                >
                    <x-lucide-book-open class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>Textbooks</span>
                </button>

                <button
                    type="button"
                    data-quick-filter="dorm"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-medium text-slate-800 shadow-xs transition hover:bg-white"
                >
                    <x-lucide-house class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>Dorm</span>
                </button>
            </div>
        </div>

            <div class="mt-8 flex justify-end sm:mt-0">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-[#023C2E]/85 px-3.5 py-1.5 text-xs font-semibold text-emerald-100 backdrop-blur sm:absolute sm:right-6 sm:bottom-6 lg:right-8">
                    <span class="relative flex h-2.5 w-2.5 items-center justify-center" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="green-point-light relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    520+ items
                </span>
            </div>
        </div>
    </div>
</section>
