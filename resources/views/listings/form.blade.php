@extends('layouts.app')

@php
    $isEditing = $listing !== null;
    $pageTitle = $isEditing ? 'Edit listing' : 'Create listing';
    $priceValue = old('price', $listing?->price_minor === null ? '' : ($listing->currency === 'KHR' ? (string) $listing->price_minor : number_format($listing->price_minor / 100, 2, '.', '')));
@endphp

@section('title', $pageTitle.' - PsaNisit')

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('my.listings.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#006B4F] hover:underline">
            <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
            Back to My Listings
        </a>

        <div class="mt-5">
            <p class="text-xs font-bold tracking-[0.16em] text-[#026B4A] uppercase">Seller dashboard</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $pageTitle }}</h1>
            <p class="mt-2 text-sm text-slate-600">Add clear details and choose a public campus pickup spot.</p>
        </div>

        @unless ($canPublish)
            <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                Student verification is required before publishing. An administrator can review your school details; you can save this listing as a draft while verification is pending.
            </div>
        @endunless

        <x-validation-summary />

        <form
            method="POST"
            action="{{ $isEditing ? route('my.listings.update', $listing) : route('my.listings.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-8"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-800">Listing title</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        maxlength="180"
                        required
                        value="{{ old('title', $listing?->title) }}"
                        placeholder="e.g. Casio scientific calculator"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#006B4F] focus:outline-none @error('title') border-rose-400 @enderror"
                    >
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-800">Listing type</label>
                    <select id="type" name="type" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('type') border-rose-400 @enderror">
                        <option value="sale" {{ old('type', $listing?->type ?? 'sale') === 'sale' ? 'selected' : '' }}>For sale</option>
                        <option value="free" {{ old('type', $listing?->type) === 'free' ? 'selected' : '' }}>Free</option>
                        <option value="swap" {{ old('type', $listing?->type) === 'swap' ? 'selected' : '' }}>Swap</option>
                    </select>
                    @error('type') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-800">Category</label>
                    <select id="category" name="category" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('category') border-rose-400 @enderror">
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" {{ old('category', $listing?->category) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="condition" class="block text-sm font-semibold text-slate-800">Condition</label>
                    <select id="condition" name="condition" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('condition') border-rose-400 @enderror">
                        @foreach ($conditions as $condition)
                            <option value="{{ $condition }}" {{ old('condition', $listing?->condition ?? 'Good') === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                        @endforeach
                    </select>
                    @error('condition') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="campus_code" class="block text-sm font-semibold text-slate-800">Campus</label>
                    <select id="campus_code" name="campus_code" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('campus_code') border-rose-400 @enderror">
                        @foreach ($campuses as $code => $campus)
                            <option value="{{ $code }}" {{ old('campus_code', $listing?->campus_code ?? 'RUPP') === $code ? 'selected' : '' }}>{{ $campus }}</option>
                        @endforeach
                    </select>
                    @error('campus_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pickup_spot" class="block text-sm font-semibold text-slate-800">Public pickup spot</label>
                    <input
                        id="pickup_spot"
                        name="pickup_spot"
                        type="text"
                        maxlength="180"
                        required
                        value="{{ old('pickup_spot', $listing?->pickup_spot) }}"
                        placeholder="e.g. Main library entrance"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('pickup_spot') border-rose-400 @enderror"
                    >
                    @error('pickup_spot') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-800">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        maxlength="5000"
                        required
                        placeholder="Describe what is included, how it works, and any wear a buyer should know about."
                        class="mt-1.5 w-full resize-y rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed focus:border-[#006B4F] focus:outline-none @error('description') border-rose-400 @enderror"
                    >{{ old('description', $listing?->description) }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-slate-800">Price <span class="font-normal text-slate-500">(sale listings)</span></label>
                    <input
                        id="price"
                        name="price"
                        type="number"
                        min="0.01"
                        step="any"
                        value="{{ $priceValue }}"
                        placeholder="0.00"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('price') border-rose-400 @enderror"
                    >
                    <p class="mt-1 text-xs text-slate-500">Enter whole riels for KHR. Free and swap listings do not use a price.</p>
                    @error('price') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="currency" class="block text-sm font-semibold text-slate-800">Currency</label>
                    <select id="currency" name="currency" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('currency') border-rose-400 @enderror">
                        <option value="USD" {{ old('currency', $listing?->currency ?? 'USD') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="KHR" {{ old('currency', $listing?->currency) === 'KHR' ? 'selected' : '' }}>KHR (៛)</option>
                    </select>
                    @error('currency') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="swap_wanted" class="block text-sm font-semibold text-slate-800">Looking for <span class="font-normal text-slate-500">(swap listings)</span></label>
                    <input
                        id="swap_wanted"
                        name="swap_wanted"
                        type="text"
                        maxlength="500"
                        value="{{ old('swap_wanted', $listing?->swap_wanted) }}"
                        placeholder="e.g. Textbooks, a desk lamp, or a USB hub"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('swap_wanted') border-rose-400 @enderror"
                    >
                    @error('swap_wanted') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="retail_note" class="block text-sm font-semibold text-slate-800">Retail price or extra note <span class="font-normal text-slate-500">(optional)</span></label>
                    <input
                        id="retail_note"
                        name="retail_note"
                        type="text"
                        maxlength="120"
                        value="{{ old('retail_note', $listing?->retail_note) }}"
                        placeholder="e.g. Retail about $30"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('retail_note') border-rose-400 @enderror"
                    >
                    @error('retail_note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="pickup_tip" class="block text-sm font-semibold text-slate-800">Pickup tip <span class="font-normal text-slate-500">(optional)</span></label>
                    <textarea
                        id="pickup_tip"
                        name="pickup_tip"
                        rows="2"
                        maxlength="1000"
                        placeholder="Share a useful detail for meeting safely at this public campus spot."
                        class="mt-1.5 w-full resize-y rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-[#006B4F] focus:outline-none @error('pickup_tip') border-rose-400 @enderror"
                    >{{ old('pickup_tip', $listing?->pickup_tip) }}</textarea>
                    @error('pickup_tip') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="images" class="block text-sm font-semibold text-slate-800">Photos</label>
                    <input
                        id="images"
                        name="images[]"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white text-sm text-slate-700 file:mr-4 file:rounded-l-xl file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-[#006B4F]"
                    >
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, or WebP. Up to 5 photos total, 4 MB each.</p>
                    @error('images') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @error('images.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

                    @if ($isEditing && $listing->photos->isNotEmpty())
                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($listing->photos as $photo)
                                <label class="relative cursor-pointer overflow-hidden rounded-xl border border-slate-200 bg-white">
                                    <img src="{{ $photo->url() }}" alt="{{ $photo->alt_text ?: $listing->title }}" class="aspect-[4/3] w-full object-cover">
                                    <span class="flex items-center gap-2 px-3 py-2 text-xs text-slate-700">
                                        <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                        Remove photo
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @error('verification')
                <p class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ $message }}</p>
            @enderror

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('my.listings.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Cancel</a>
                <button type="submit" name="intent" value="draft" class="inline-flex items-center justify-center rounded-full border border-[#006B4F] px-5 py-2.5 text-sm font-semibold text-[#006B4F] transition hover:bg-emerald-50">
                    Save draft
                </button>
                @if ($canPublish)
                    <button type="submit" name="intent" value="publish" class="inline-flex items-center justify-center rounded-full bg-[#006B4F] px-5 py-2.5 text-sm font-bold text-white shadow-xs transition hover:bg-[#00553E]">
                        {{ $isEditing && $listing->status === 'available' ? 'Save and publish' : 'Publish listing' }}
                    </button>
                @else
                    <button type="button" disabled class="inline-flex cursor-not-allowed items-center justify-center rounded-full bg-slate-300 px-5 py-2.5 text-sm font-bold text-slate-600">
                        Verify to publish
                    </button>
                @endif
            </div>
        </form>
    </section>
@endsection
