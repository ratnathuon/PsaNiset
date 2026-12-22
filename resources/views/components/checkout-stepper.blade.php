@props([
    'current' => 1,
])

@php
    $steps = [
        1 => ['label' => 'Cart', 'route' => route('cart')],
        2 => ['label' => 'Checkout & Meetup', 'route' => route('checkout')],
        3 => ['label' => 'Payment', 'route' => route('checkout.payment')],
        4 => ['label' => 'Confirmed', 'route' => route('checkout.confirmed')],
    ];
@endphp

<div
    data-checkout-stepper
    data-current-step="{{ $current }}"
    class="mt-6 rounded-2xl border border-[#DCE6F5] bg-white px-4 py-4 shadow-2xs sm:px-8"
>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach ($steps as $stepNumber => $step)
            @php
                $isCompleted = $stepNumber < $current || $current === 4;
                $isActive = $stepNumber === $current;
                $isClickable = $stepNumber < $current && $current < 4;
            @endphp

            <div class="flex items-center gap-2.5">
                @if ($isClickable)
                    <a href="{{ $step['route'] }}" class="flex items-center gap-2.5 group">
                        <span
                            data-step-badge="{{ $stepNumber }}"
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#006B4F] text-white transition group-hover:scale-105"
                        >
                            <x-lucide-check class="h-3.5 w-3.5" aria-hidden="true" />
                        </span>
                        <span
                            data-step-label="{{ $stepNumber }}"
                            class="text-xs font-semibold text-slate-700 transition group-hover:text-[#006B4F] sm:text-sm"
                        >
                            {{ $step['label'] }}
                        </span>
                    </a>
                @else
                    <span
                        data-step-badge="{{ $stepNumber }}"
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $isCompleted || $isActive ? 'bg-[#006B4F] text-white' : 'bg-slate-100 font-semibold text-slate-500' }} {{ $isActive ? 'ring-4 ring-emerald-200/70' : '' }}"
                    >
                        @if ($isCompleted)
                            <x-lucide-check class="h-3.5 w-3.5" aria-hidden="true" />
                        @else
                            {{ $stepNumber }}
                        @endif
                    </span>
                    <span
                        data-step-label="{{ $stepNumber }}"
                        class="text-xs sm:text-sm {{ $isActive ? 'font-bold text-[#006B4F]' : ($isCompleted ? 'font-semibold text-slate-700' : 'font-medium text-slate-500') }}"
                    >
                        {{ $step['label'] }}
                    </span>
                @endif

                @if ($stepNumber < 4)
                    <span class="hidden h-0.5 flex-1 overflow-hidden rounded-full bg-slate-200 sm:block">
                        <span
                            data-step-line="{{ $stepNumber }}"
                            class="block h-full w-full origin-left rounded-full bg-[#006B4F] {{ $stepNumber < $current ? 'scale-x-100' : 'scale-x-0' }}"
                        ></span>
                    </span>
                @endif
            </div>
        @endforeach
    </div>
</div>
