@extends('layouts.auth')

@section('title', 'Create account — PsaNisit')
@section('aside-heading', 'Join your campus student marketplace.')
@section('aside-description', 'Create your account with university details and verify your school email. Student identity review is completed separately before trading.')

@section('content')
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Student registration</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Create account</h2>
        <p class="mt-1.5 text-sm text-slate-500">Tell us about your university and school email to get started.</p>
    </div>

    <x-validation-summary />

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="block text-xs font-semibold text-slate-700">First name</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <x-lucide-user class="h-4 w-4" aria-hidden="true" />
                    </span>
                    <input
                        id="first_name"
                        name="first_name"
                        type="text"
                        value="{{ old('first_name') }}"
                        required
                        autofocus
                        autocomplete="given-name"
                        placeholder="Sokha"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('first_name') border-rose-400 @enderror"
                    >
                </div>
                @error('first_name')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_name" class="block text-xs font-semibold text-slate-700">Last name</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <x-lucide-user class="h-4 w-4" aria-hidden="true" />
                    </span>
                    <input
                        id="last_name"
                        name="last_name"
                        type="text"
                        value="{{ old('last_name') }}"
                        required
                        autocomplete="family-name"
                        placeholder="Chan"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('last_name') border-rose-400 @enderror"
                    >
                </div>
                @error('last_name')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="university" class="block text-xs font-semibold text-slate-700">University</label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-lucide-building-2 class="h-4 w-4" aria-hidden="true" />
                </span>
                <select
                    id="university"
                    name="university"
                    required
                    class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-9 pl-10 text-sm text-slate-900 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('university') border-rose-400 @enderror"
                >
                    <option value="" disabled {{ old('university') ? '' : 'selected' }}>Select your university</option>
                    @foreach ($universities as $university)
                        <option value="{{ $university }}" {{ old('university') === $university ? 'selected' : '' }}>
                            {{ $university }}
                        </option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                    <x-lucide-chevron-down class="h-4 w-4" aria-hidden="true" />
                </span>
            </div>
            @error('university')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700">School email</label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-lucide-mail class="h-4 w-4" aria-hidden="true" />
                </span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="student@your-school.edu.kh"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('email') border-rose-400 @enderror"
                >
            </div>
            <p class="mt-1 text-xs text-slate-500">Use the school email you can access. Microsoft 365/Outlook addresses are supported.</p>
            @error('email')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="major" class="block text-xs font-semibold text-slate-700">Major</label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-lucide-graduation-cap class="h-4 w-4" aria-hidden="true" />
                </span>
                <input
                    id="major"
                    name="major"
                    type="text"
                    value="{{ old('major') }}"
                    required
                    placeholder="e.g. Computer Science, Finance"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('major') border-rose-400 @enderror"
                >
            </div>
            @error('major')
                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <x-lucide-lock class="h-4 w-4" aria-hidden="true" />
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Min. 8 characters"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-10 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('password') border-rose-400 @enderror"
                    >
                    <button
                        type="button"
                        data-password-toggle
                        aria-label="Show or hide password"
                        class="absolute inset-y-0 right-3 flex items-center text-slate-400 transition hover:text-slate-700"
                    >
                        <x-lucide-eye data-eye-open class="h-4 w-4" aria-hidden="true" />
                        <x-lucide-eye-off data-eye-closed class="hidden h-4 w-4" aria-hidden="true" />
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700">Confirm password</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <x-lucide-lock class="h-4 w-4" aria-hidden="true" />
                    </span>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Repeat password"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-10 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none"
                    >
                    <button
                        type="button"
                        data-password-toggle
                        aria-label="Show or hide confirmation password"
                        class="absolute inset-y-0 right-3 flex items-center text-slate-400 transition hover:text-slate-700"
                    >
                        <x-lucide-eye data-eye-open class="h-4 w-4" aria-hidden="true" />
                        <x-lucide-eye-off data-eye-closed class="hidden h-4 w-4" aria-hidden="true" />
                    </button>
                </div>
            </div>
        </div>

        <button
            type="submit"
            class="mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-[#026B4A] px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-[#02553B] focus:ring-2 focus:ring-[#026B4A]/30 focus:outline-none"
        >
            <x-lucide-user class="h-4 w-4" aria-hidden="true" />
            <span>Create account</span>
        </button>
    </form>

    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[#026B4A] hover:underline">
            Log in
        </a>
    </p>
@endsection
