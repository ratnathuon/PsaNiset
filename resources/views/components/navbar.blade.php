<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-[#F4F8FF]/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-slate-900">
            <img src="{{ asset('images/PsaNisitLogo.jpg') }}" alt="PsaNisit Logo" class="h-8 w-8 rounded-lg object-cover shadow-2xs">
            <span class="text-base font-bold tracking-tight">PsaNisit</span>
        </a>

        <nav aria-label="Primary" class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
            <a href="{{ route('home') }}" class="transition hover:text-[#026B4A] {{ request()->routeIs('home') ? 'font-semibold text-[#026B4A]' : '' }}">Home</a>
            <a href="{{ route('how-it-works') }}" class="transition hover:text-[#026B4A] {{ request()->routeIs('how-it-works') ? 'font-semibold text-[#026B4A]' : '' }}">How it works</a>
            <a href="{{ route('home') }}#safety" class="transition hover:text-[#026B4A]">Safety</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-2.5">
            @if (request()->routeIs('marketplace', 'marketplace.show'))
                <div class="relative" data-cart-dropdown>
                    <button
                        type="button"
                        data-cart-toggle
                        aria-expanded="false"
                        aria-haspopup="true"
                        aria-controls="navbar-cart-panel"
                        aria-label="Shopping cart"
                        class="relative inline-flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-emerald-300 hover:text-[#026B4A]"
                    >
                        <x-lucide-shopping-cart class="h-4 w-4" aria-hidden="true" />
                        <span class="hidden sm:inline">Cart</span>
                        <span
                            data-cart-count
                            class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#026B4A] px-1.5 text-[11px] font-bold text-white tabular-nums"
                        >0</span>
                    </button>

                    <div
                        id="navbar-cart-panel"
                        data-cart-panel
                        class="hidden absolute right-0 z-50 mt-2.5 w-[min(20rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
                    >
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <div class="flex items-center gap-2">
                                <x-lucide-shopping-bag class="h-4 w-4 text-[#026B4A]" aria-hidden="true" />
                                <span class="text-sm font-bold text-slate-900">Your Cart</span>
                            </div>
                            <button
                                type="button"
                                data-cart-clear
                                class="text-xs font-semibold text-slate-400 transition hover:text-rose-600"
                            >
                                Clear all
                            </button>
                        </div>

                        <div data-cart-items class="max-h-[207px] divide-y divide-slate-100 overflow-y-auto px-4"></div>

                        <div data-cart-empty class="px-4 py-8 text-center">
                            <p class="text-sm font-semibold text-slate-700">Your cart is empty</p>
                            <p class="mt-1 text-xs text-slate-500">Click "Add to cart" on any listing below to save it here.</p>
                        </div>

                        <div data-cart-footer class="hidden border-t border-slate-100 bg-slate-50/80 px-4 py-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-500">Estimated total</span>
                                <span data-cart-total class="text-sm font-bold text-[#026B4A] tabular-nums">$0</span>
                            </div>
                            <a
                                href="{{ route('checkout') }}"
                                class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-full bg-[#026B4A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B]"
                            >
                                <span>Proceed to Checkout</span>
                                <x-lucide-arrow-right class="h-3.5 w-3.5" aria-hidden="true" />
                            </a>

                            <a
                                href="{{ route('cart') }}"
                                class="mt-2 flex w-full items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                            >
                                View Full Cart
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <a
                href="#lang"
                aria-label="Language"
                class="hidden h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:text-[#026B4A] sm:inline-flex"
            >
                <span>EN</span>
            </a>

            <a
                href="#darkmode"
                aria-label="darkmode"
                class="hidden h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:text-[#026B4A] sm:inline-flex"
            >
                <x-lucide-moon class="h-4 w-4" aria-hidden="true" />
            </a>

            @unless (request()->routeIs('marketplace', 'marketplace.show'))
                <a
                    href="{{ route('marketplace') }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#026B4A] px-4 py-2 text-xs font-semibold text-white shadow-2xs transition hover:bg-[#02553B] sm:text-sm"
                >
                    <span>Open Marketplace</span>
                </a>
            @endunless

            <div class="relative hidden sm:block" data-profile-dropdown>
                @auth
                    @php
                        $navUser = auth()->user();
                        $navFirstName = $navUser->first_name ?: \Illuminate\Support\Str::before($navUser->name, ' ');
                        $navLastName = $navUser->last_name ?: trim(\Illuminate\Support\Str::after($navUser->name, ' '));
                        $navInitials = \Illuminate\Support\Str::upper(
                            \Illuminate\Support\Str::substr($navFirstName, 0, 1).
                            \Illuminate\Support\Str::substr($navLastName ?: $navFirstName, 0, 1)
                        );
                    @endphp

                    <button
                        type="button"
                        data-profile-menu-toggle
                        aria-expanded="false"
                        aria-haspopup="menu"
                        aria-controls="profile-dropdown-menu"
                        aria-label="Student account menu"
                        class="inline-flex items-center gap-2 rounded-full border border-[#D4E2F7] bg-white py-1 pr-3 pl-1.5 shadow-2xs transition hover:border-emerald-300"
                    >
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#006B4F] text-xs font-bold text-white">
                            {{ $navInitials }}
                        </span>
                        <span class="text-sm font-bold text-[#0F1B2D]">{{ $navFirstName }}</span>
                        <x-lucide-chevron-down data-profile-chevron class="h-3.5 w-3.5 text-[#006B4F] transition-transform duration-150" aria-hidden="true" />
                    </button>

                    <div
                        id="profile-dropdown-menu"
                        data-profile-menu
                        role="menu"
                        class="hidden absolute right-0 z-50 mt-2.5 w-72 rounded-3xl border border-[#D4E2F7] bg-white p-2 shadow-xl shadow-slate-900/10"
                    >
                        <div class="flex items-center gap-3 px-3 py-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#006B4F] text-sm font-bold text-white">
                                {{ $navInitials }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0F1B2D]">{{ $navUser->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $navUser->email }}</p>
                            </div>
                        </div>

                        <div class="mx-3 border-t border-[#DCE6F5]"></div>

                        <div class="py-1.5">
                            <a
                                href="{{ route('my.listings.index') }}"
                                role="menuitem"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-[#0F1B2D] transition hover:bg-slate-50"
                            >
                                <span>My Account &amp; Listings</span>
                            </a>
                            <a href="{{ route('my.orders.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                <x-lucide-receipt-text class="h-4 w-4 text-slate-500" aria-hidden="true" />
                                <span>My Orders</span>
                            </a>
                            <a href="{{ route('my.profile.edit') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                <x-lucide-user-round class="h-4 w-4 text-slate-500" aria-hidden="true" />
                                <span>Contact settings</span>
                            </a>
                            @if ($navUser->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    <x-lucide-shield-check class="h-4 w-4 text-slate-500" aria-hidden="true" />
                                    <span>Admin Dashboard</span>
                                </a>
                            @endif

                            <a
                                href="{{ route('marketplace') }}"
                                role="menuitem"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-[#0F1B2D] transition hover:bg-slate-50"
                            >
                                <span>Saved Items</span>
                                <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-[#D7F6E4] px-2 py-0.5 text-xs font-bold text-[#006B4F] tabular-nums">
                                    3
                                </span>
                            </a>

                            <a
                                href="{{ route('marketplace') }}"
                                role="menuitem"
                                class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-[#0F1B2D] transition hover:bg-slate-50"
                            >
                                <span>Messages</span>
                                <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-[#D7F6E4] px-2 py-0.5 text-xs font-bold text-[#006B4F] tabular-nums">
                                    2
                                </span>
                            </a>

                            <a
                                href="{{ route('my.listings.create') }}"
                                role="menuitem"
                                class="flex items-center gap-1.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#006B4F] transition hover:bg-emerald-50/70"
                            >
                                <span>+ Post New Item</span>
                            </a>
                        </div>

                        <div class="mx-3 border-t border-[#DCE6F5]"></div>

                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button
                                type="submit"
                                role="menuitem"
                                class="flex w-full items-center rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50/70"
                            >
                                Log out
                            </button>
                        </form>
                    </div>
                @else
                    <button
                        type="button"
                        data-profile-menu-toggle
                        aria-expanded="false"
                        aria-haspopup="menu"
                        aria-controls="profile-dropdown-menu"
                        aria-label="Student account menu"
                        class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-slate-300"
                    >
                        <x-lucide-user class="h-4 w-4" aria-hidden="true" />
                        <x-lucide-chevron-down data-profile-chevron class="h-3.5 w-3.5 text-slate-400 transition-transform duration-150" aria-hidden="true" />
                    </button>

                    <div
                        id="profile-dropdown-menu"
                        data-profile-menu
                        role="menu"
                        class="hidden absolute right-0 z-50 mt-2.5 w-60 rounded-2xl border border-blue-200/70 bg-white px-2 py-1.5 shadow-lg shadow-slate-900/8"
                    >
                        <a
                            href="{{ route('register') }}"
                            role="menuitem"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                        >
                            <x-lucide-user class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                            <span>Create account</span>
                        </a>

                        <div class="mx-3 border-t border-blue-100"></div>

                        <a
                            href="{{ route('login') }}"
                            role="menuitem"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50"
                        >
                            <x-lucide-log-in class="h-4 w-4 shrink-0 text-[#026B4A]" aria-hidden="true" />
                            <span>Log in</span>
                        </a>
                    </div>
                @endauth
            </div>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-nav"
                aria-label="Toggle navigation menu"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 md:hidden"
            >
                <x-lucide-menu class="h-5 w-5" aria-hidden="true" />
            </button>
        </div>
    </div>

    <div id="mobile-nav" data-mobile-menu class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
        <nav aria-label="Mobile" class="flex flex-col gap-2 text-sm font-medium text-slate-700">
            <a href="{{ route('marketplace') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Market</a>
            <a href="{{ route('how-it-works') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50 {{ request()->routeIs('how-it-works') ? 'bg-emerald-50 font-semibold text-[#026B4A]' : '' }}">How it works</a>
            <a href="{{ route('home') }}#safety" class="rounded-lg px-3 py-2 hover:bg-slate-50">Safety</a>
            <a href="{{ route('marketplace', ['type' => 'free']) }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Free items</a>
            <div class="my-1 border-t border-slate-100"></div>
            @auth
                <div class="flex items-center gap-2.5 px-3 py-1.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#006B4F] text-xs font-bold text-white">
                        {{ $navInitials }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-bold text-slate-900">{{ $navUser->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $navUser->email }}</p>
                    </div>
                </div>
                <a href="{{ route('my.listings.index') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-800 hover:bg-slate-50">My Account &amp; Listings</a>
                <a href="{{ route('my.orders.index') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-800 hover:bg-slate-50">My Orders</a>
                <a href="{{ route('my.profile.edit') }}" class="rounded-lg px-3 py-2 font-semibold text-slate-800 hover:bg-slate-50">Contact settings</a>
                <a href="{{ route('marketplace') }}" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-50">
                    <span>Saved Items</span>
                    <span class="rounded-full bg-[#D7F6E4] px-2 py-0.5 text-xs font-bold text-[#006B4F]">3</span>
                </a>
                <a href="{{ route('marketplace') }}" class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-slate-50">
                    <span>Messages</span>
                    <span class="rounded-full bg-[#D7F6E4] px-2 py-0.5 text-xs font-bold text-[#006B4F]">2</span>
                </a>
                <a href="{{ route('my.listings.create') }}" class="rounded-lg px-3 py-2 font-semibold text-[#006B4F] hover:bg-emerald-50/70">+ Post New Item</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left font-semibold text-rose-600 hover:bg-rose-50/70">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('register') }}" class="rounded-lg px-3 py-2 font-semibold text-[#026B4A] hover:bg-slate-50">Create account</a>
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Log in</a>
            @endauth
        </nav>
    </div>
</header>
