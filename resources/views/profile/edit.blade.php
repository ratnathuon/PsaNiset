@extends('layouts.app')

@section('title', 'Contact Settings — PsaNisit')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('my.listings.index') }}" class="text-sm font-semibold text-emerald-800 hover:underline">← Back to My Listings</a>
        <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900">Contact settings</h1>
        <p class="mt-2 text-sm text-slate-600">Choose whether buyers can reach you through Telegram. Your phone number is never shown here.</p>

        @if (session('status'))
            <div role="status" class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        <x-validation-summary />

        <form method="POST" action="{{ route('my.profile.update') }}" class="mt-6 space-y-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs sm:p-8">
            @csrf
            @method('PATCH')

            <div>
                <label for="telegram_username" class="block text-sm font-bold text-slate-900">Telegram username</label>
                <div class="mt-2 flex overflow-hidden rounded-xl border border-slate-300 focus-within:border-emerald-700">
                    <span class="flex items-center bg-slate-50 px-3 text-sm text-slate-500">@</span>
                    <input
                        id="telegram_username"
                        name="telegram_username"
                        type="text"
                        value="{{ old('telegram_username', $user->telegram_username) }}"
                        maxlength="33"
                        autocomplete="off"
                        placeholder="your_username"
                        class="min-w-0 flex-1 px-3 py-2.5 text-sm text-slate-900 outline-none"
                    >
                </div>
                @error('telegram_username')
                    <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-slate-500">Use 5–32 letters, numbers, or underscores. You can enter the username with or without @.</p>
            </div>

            <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <input
                    type="checkbox"
                    name="telegram_public"
                    value="1"
                    @checked(old('telegram_public', $user->telegram_public))
                    class="mt-0.5 h-4 w-4 rounded accent-emerald-800"
                >
                <span>
                    <span class="block text-sm font-bold text-slate-900">Show Telegram contact on my listings</span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-600">When enabled, eligible signed-in students can open your Telegram profile from a listing. They still need to send the message themselves.</span>
                </span>
            </label>

            @error('telegram_public')
                <p class="text-xs text-rose-700">{{ $message }}</p>
            @enderror

            <button type="submit" class="rounded-full bg-emerald-800 px-6 py-3 text-sm font-bold text-white transition hover:bg-emerald-900">Save contact settings</button>
        </form>
    </div>
@endsection
