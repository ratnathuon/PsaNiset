@extends('layouts.app')

@section('title', 'Edit '.$listing->title.' — Admin Listings — PsaNisit')

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <a
                href="{{ route('admin.listings.show', $listing) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#026B4A]"
            >
                <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Back to Listing</span>
            </a>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                Edit Listing
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                {{ $listing->listing_id }} &middot; Price is stored in the listing currency's smallest unit.
            </p>

            <form method="POST" action="{{ route('admin.listings.update', $listing) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700">Title</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $listing->title) }}"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                    >
                    @error('title')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="type" class="block text-xs font-bold text-slate-700">Type</label>
                        <select
                            id="type"
                            name="type"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                            @foreach (['sale' => 'Sale', 'swap' => 'Swap', 'free' => 'Free'] as $typeValue => $typeLabel)
                                <option value="{{ $typeValue }}" {{ old('type', $listing->type) === $typeValue ? 'selected' : '' }}>
                                    {{ $typeLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-xs font-bold text-slate-700">Price</label>
                        <input
                            id="price"
                            name="price"
                            type="text"
                            required
                            value="{{ old('price', $listing->price) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        <p class="mt-1 text-[11px] text-slate-500">Enter a positive amount for sale listings, <code>Swap</code> for swaps, or <code>Free</code> for free listings.</p>
                        @error('price')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="currency" class="block text-xs font-bold text-slate-700">Currency</label>
                        <select id="currency" name="currency" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none">
                            @foreach (['USD', 'KHR'] as $currency)
                                <option value="{{ $currency }}" {{ old('currency', $listing->currency) === $currency ? 'selected' : '' }}>{{ $currency }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-xs font-bold text-slate-700">Category</label>
                        <select
                            id="category"
                            name="category"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                            @foreach ($categories as $slug => $label)
                                <option value="{{ $slug }}" {{ old('category', $listing->category) === $slug ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="retail_note" class="block text-xs font-bold text-slate-700">Retail Note</label>
                        <input
                            id="retail_note"
                            name="retail_note"
                            type="text"
                            value="{{ old('retail_note', $listing->retail_note) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        @error('retail_note')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="campus" class="block text-xs font-bold text-slate-700">Campus</label>
                        <input
                            id="campus"
                            name="campus"
                            type="text"
                            required
                            value="{{ old('campus', $listing->campus) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        @error('campus')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="campus_code" class="block text-xs font-bold text-slate-700">Campus Code</label>
                        <input
                            id="campus_code"
                            name="campus_code"
                            type="text"
                            required
                            value="{{ old('campus_code', $listing->campus_code) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        @error('campus_code')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="condition" class="block text-xs font-bold text-slate-700">Condition</label>
                        <input
                            id="condition"
                            name="condition"
                            type="text"
                            required
                            value="{{ old('condition', $listing->condition) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        @error('condition')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="condition_detail" class="block text-xs font-bold text-slate-700">Condition Detail</label>
                        <input
                            id="condition_detail"
                            name="condition_detail"
                            type="text"
                            value="{{ old('condition_detail', $listing->condition_detail) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                        @error('condition_detail')
                            <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="pickup_campus" class="block text-xs font-bold text-slate-700">Pickup Campus</label>
                        <input
                            id="pickup_campus"
                            name="pickup_campus"
                            type="text"
                            value="{{ old('pickup_campus', $listing->pickup_campus) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="pickup_spot" class="block text-xs font-bold text-slate-700">Pickup Spot</label>
                        <input
                            id="pickup_spot"
                            name="pickup_spot"
                            type="text"
                            value="{{ old('pickup_spot', $listing->pickup_spot) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="pickup_tip" class="block text-xs font-bold text-slate-700">Pickup Tip</label>
                    <textarea
                        id="pickup_tip"
                        name="pickup_tip"
                        rows="2"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                    >{{ old('pickup_tip', $listing->pickup_tip) }}</textarea>
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:border-[#026B4A] focus:outline-none"
                    >{{ old('description', $listing->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-full bg-[#026B4A] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#02553B]"
                    >
                        Save changes
                    </button>

                    <a
                        href="{{ route('admin.listings.show', $listing) }}"
                        class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
