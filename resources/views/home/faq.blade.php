<section id="faq" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-5">
            <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">FAQ</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Questions, answered</h2>
        </div>

        @php
            $faqs = [
                [
                    'question' => 'Who can use PsaNisit?',
                    'answer' => 'PsaNisit is built for university and college students across Cambodia, including RUPP, ITC, NUM, AUPP, CADT, Norton, and partner campuses.',
                ],
                [
                    'question' => 'How do student IDs get verified?',
                    'answer' => 'Upload a photo of your current university ID card or sign up with your official campus email. Verification usually finishes within a few hours.',
                ],
                [
                    'question' => 'How do payments and meetups work?',
                    'answer' => 'Buyers and sellers meet on campus at a public location, inspect the item together, and settle directly via cash or ABA transfer—no online escrow fees.',
                ],
                [
                    'question' => 'Are free items really free?',
                    'answer' => 'Yes. Graduating seniors and students moving dorms regularly post textbooks, fans, and desk items for free pickup on campus.',
                ],
                [
                    'question' => 'Can I request a swap instead?',
                    'answer' => 'Yes! Look for listings tagged Swap or message a seller to propose trading textbooks, calculators, or study gear of similar value.',
                ],
            ];
        @endphp

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs lg:col-span-7">
            <div class="divide-y divide-slate-200/80">
                @foreach ($faqs as $faq)
                    <div data-faq-item>
                        <button
                            type="button"
                            data-faq-trigger
                            aria-expanded="false"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-slate-900 transition hover:bg-slate-50/80"
                        >
                            <span>{{ $faq['question'] }}</span>
                            <span data-faq-icon class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-base font-medium text-slate-400">+</span>
                        </button>
                        <div data-faq-panel class="hidden px-5 pb-4 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
