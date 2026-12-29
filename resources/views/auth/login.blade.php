@extends('layouts.auth')

@section('title', 'Log in — PsaNisit')
@section('aside-heading', 'Welcome back to your campus market.')
@section('aside-description', 'Sign in with your school email to browse listings and manage your account. Trading features require student verification.')

@section('content')
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Student account</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Log in</h2>
        <p class="mt-1.5 text-sm text-slate-500">Enter your school email and password to continue.</p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-[#003C2D]">
            {{ session('status') }}
        </div>
    @endif

    <x-validation-summary />

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
        @csrf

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
                    autofocus
                    autocomplete="email"
                    placeholder="student@rupp.edu.kh"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('email') border-rose-400 @enderror"
                >
            </div>
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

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
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pr-11 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#026B4A] focus:bg-white focus:ring-2 focus:ring-[#026B4A]/15 focus:outline-none @error('password') border-rose-400 @enderror"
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
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-[#026B4A] focus:ring-[#026B4A]"
                >
                <span>Remember me</span>
            </label>
        </div>

        <button
            type="submit"
            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#026B4A] px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-[#02553B] focus:ring-2 focus:ring-[#026B4A]/30 focus:outline-none"
        >
            <x-lucide-log-in class="h-4 w-4" aria-hidden="true" />
            <span>Log in</span>
        </button>
    </form>

    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-[#026B4A] hover:underline">
            Create account
        </a>
    </p>
@endsection
