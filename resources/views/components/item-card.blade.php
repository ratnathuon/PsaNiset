@props([
    'title',
    'listingId' => null,
    'sellerId' => null,
    'currency' => 'USD',
    'price',
    'badge' => 'Sale',
    'campus',
    'image',
    'category' => '',
    'href' => '',
    'campusCode' => '',
    'condition' => 'Good',
    'seller' => 'Campus seller',
    'pickupSpot' => '',
    'retail' => '',
    'filterable' => true,
    'showCartButton' => false,
])

@php
    $badgeClasses = match (strtolower($badge)) {
        'swap' => 'bg-[#D7F6E4] text-[#024A34]',
        'free' => 'bg-[#026B4A] text-white',
        default => 'bg-[#026B4A] text-white',
    };

    $detailUrl = $href ?: route('marketplace.show', \Illuminate\Support\Str::slug($title));
@endphp

<article
    @if ($filterable)
        data-market-item
        data-title="{{ $title }}"
        data-campus="{{ $campus }}"
        data-category="{{ $category }}"
    @endif
    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
>
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
        <a href="{{ $detailUrl }}" class="block h-full w-full">
            <img
                src="{{ $image }}"
                alt="{{ $title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
            >
        </a>

        <span class="pointer-events-none absolute top-3 left-3 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold tracking-wide {{ $badgeClasses }}">
            {{ $badge }}
        </span>

        <button
            type="button"
            data-favorite-btn
            aria-pressed="false"
            aria-label="Save {{ $title }}"
            class="absolute top-3 right-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-slate-600 shadow-xs transition hover:scale-105 hover:bg-white"
        >
            <x-lucide-heart data-heart-icon class="h-4 w-4 fill-none text-slate-600 transition" aria-hidden="true" />
        </button>
    </div>

    <div class="flex flex-1 flex-col justify-between gap-2 p-4">
        <a href="{{ $detailUrl }}" class="flex items-baseline justify-between gap-3 transition hover:text-[#026B4A]">
            <h3 class="truncate text-sm font-semibold text-slate-900 group-hover:text-[#026B4A]">{{ $title }}</h3>
            <span class="shrink-0 text-sm font-bold text-[#026B4A]">{{ $price }}</span>
        </a>

        <div class="flex items-center gap-1.5 text-xs text-slate-500">
            <x-lucide-map-pin class="h-3.5 w-3.5 shrink-0 text-slate-400" aria-hidden="true" />
            <span class="truncate">{{ $campus }}</span>
        </div>

        <span class="text-[11px] font-semibold text-emerald-700">Available</span>

        @if ($showCartButton)
            <button
                type="button"
                data-add-to-cart
                data-item-id="{{ $listingId }}"
                data-item-seller-id="{{ $sellerId }}"
                data-item-currency="{{ $currency }}"
                data-item-title="{{ $title }}"
                data-item-price="{{ $price }}"
                data-item-campus="{{ $campus }}"
                data-item-campus-code="{{ $campusCode ?: $campus }}"
                data-item-condition="{{ $condition }}"
                data-item-seller="{{ $seller }}"
                data-item-pickup="{{ $pickupSpot ?: $campus }}"
                data-item-retail="{{ $retail }}"
                data-item-image="{{ $image }}"
                class="mt-2 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 text-xs font-semibold text-[#026B4A] transition hover:border-[#026B4A] hover:bg-[#026B4A] hover:text-white"
            >
                <x-lucide-shopping-cart class="h-3.5 w-3.5" aria-hidden="true" />
                <span data-add-label>Add to cart</span>
            </button>
        @endif
    </div>
</article>
