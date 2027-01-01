@extends('layouts.auth')

@section('title', 'Verify school email — PsaNisit')
@section('aside-heading', 'One more step before you trade.')
@section('aside-description', 'Verify that you can access the school email on your PsaNisit account. Student identity review is a separate step.')

@section('content')
    <div>
        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#026B4A] uppercase">Email verification</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Check your school inbox</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            A verification email is being sent to <strong>{{ auth()->user()->email }}</strong>. Open the link to verify your email. Check spam/junk if it does not arrive. You can browse while you wait, but transactions require email and student verification.
        </p>
    </div>

    @if (session('status'))
        <p role="status" class="mt-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
        @csrf
        <button type="submit" class="w-full rounded-xl bg-[#026B4A] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#00553E]">
            Resend verification email
        </button>
    </form>
    <a href="{{ route('marketplace') }}" class="mt-4 block text-center text-sm font-semibold text-[#026B4A] underline underline-offset-4">
        Browse listings while you wait
    </a>
    <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
        @csrf
        <button type="submit" class="text-sm font-semibold text-slate-600 underline underline-offset-4">Sign out</button>
    </form>
@endsection
