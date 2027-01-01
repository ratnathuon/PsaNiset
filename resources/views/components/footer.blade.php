<footer class="border-t border-slate-200/80 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-slate-900">
                    <img src="{{ asset('images/PsaNisitLogo.jpg') }}" alt="PsaNisit Logo" class="h-8 w-8 rounded-lg object-cover">
                    <span class="text-base font-bold tracking-tight">PsaNisit</span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-slate-500">
                    The student-to-student marketplace for Cambodian university campuses. Buy, swap, or give away essentials safely.
                </p>
                <p class="mt-6 text-xs text-slate-400">
                    &copy; {{ date('Y') }} PsaNisit. Built for university students in Cambodia.
                </p>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-900 uppercase">Explore</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-500">
                    <li><a href="{{ route('marketplace') }}" class="transition hover:text-[#026B4A]">Campus market</a></li>
                    <li><a href="{{ route('marketplace', ['type' => 'free']) }}" class="transition hover:text-[#026B4A]">Free items</a></li>
                    <li><a href="{{ route('home') }}#categories" class="transition hover:text-[#026B4A]">Categories</a></li>
                    <li><a href="{{ route('my.listings.create') }}" class="transition hover:text-[#026B4A]">Post an item</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-900 uppercase">PsaNisit</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-500">
                    <li><a href="{{ route('how-it-works') }}" class="transition hover:text-[#026B4A]">How it works</a></li>
                    <li><a href="{{ route('home') }}#safety" class="transition hover:text-[#026B4A]">Safety guide</a></li>
                    <li><a href="{{ route('home') }}#verify-student" class="transition hover:text-[#026B4A]">Student verification</a></li>
                    <li><a href="{{ route('home') }}#faq" class="transition hover:text-[#026B4A]">Help &amp; FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
