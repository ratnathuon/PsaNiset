<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'PsaNisit — Cambodian Campus Marketplace')</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/PsaNisitLogo.jpg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#F0F4FF] text-slate-900 antialiased font-sans selection:bg-emerald-200 selection:text-emerald-950">
        <x-navbar />

        @if (session('status'))
            <div class="border-b border-emerald-200 bg-emerald-50 px-4 py-2.5 text-center text-xs font-semibold text-[#003C2D] sm:text-sm">
                {{ session('status') }}
            </div>
        @endif

        <main @if (request()->routeIs('home')) data-homepage @endif>
            @yield('content')
        </main>

        <x-footer />
    </body>
</html>
