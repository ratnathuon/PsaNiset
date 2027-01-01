@extends('layouts.app')

@section('title', $managedUser->name.' — Admin Users — PsaNisit')

@section('content')
    @php
        $firstName = $managedUser->first_name ?: \Illuminate\Support\Str::before($managedUser->name, ' ');
        $lastName = $managedUser->last_name ?: trim(\Illuminate\Support\Str::after($managedUser->name, ' '));
        $initials = \Illuminate\Support\Str::upper(
            \Illuminate\Support\Str::substr($firstName, 0, 1).
            \Illuminate\Support\Str::substr($lastName ?: $firstName, 0, 1)
        );
    @endphp

    <section class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#026B4A]"
            >
                <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Back to Users</span>
            </a>

            @if ($errors->has('user'))
                <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 sm:text-sm">
                    {{ $errors->first('user') }}
                </div>
            @endif

            <div class="mt-5 flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#006B4F] text-lg font-bold text-white">
                        {{ $initials }}
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                                {{ $managedUser->name }}
                            </h1>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ $managedUser->role === 'admin' ? 'bg-[#003C2D] text-white' : 'bg-[#EFF4FD] text-slate-700' }}">
                                {{ $managedUser->role }}
                            </span>
                            @if ($managedUser->isSuspended())
                                <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                    Suspended
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-[#D7F6E4] px-2.5 py-0.5 text-[11px] font-bold text-[#006B4F]">
                                    Active
                                </span>
                            @endif
                            @if ($managedUser->email_verified_at !== null)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#026B4A]">
                                    <x-lucide-shield-check class="h-3 w-3" aria-hidden="true" />
                                    <span>Verified</span>
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $managedUser->email }}</p>
                    </div>
                </div>

                @if ($managedUser->id !== auth()->id())
                    @if ($managedUser->isSuspended())
                        <form method="POST" action="{{ route('admin.users.reactivate', $managedUser) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#026B4A] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                            >
                                <span>Reactivate account</span>
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.suspend', $managedUser) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-5 py-2.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 sm:text-sm"
                            >
                                <span>Suspend account</span>
                            </button>
                        </form>
                    @endif
                @else
                    <span class="inline-flex items-center rounded-full bg-[#EFF4FD] px-3.5 py-2 text-xs font-semibold text-slate-600">
                        Your account (cannot suspend yourself)
                    </span>
                @endif
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                    <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">University</p>
                    <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $managedUser->university ?: 'Not set' }}</p>
                </div>

                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                    <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Major</p>
                    <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $managedUser->major ?: 'Not set' }}</p>
                </div>

                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                    <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Joined</p>
                    <p class="mt-1 text-sm font-bold text-[#0F1B2D]">{{ $managedUser->created_at?->format('M j, Y') }}</p>
                </div>

                <div class="rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] px-4 py-3">
                    <p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                        {{ $managedUser->isSuspended() ? 'Suspended On' : 'Email Verification' }}
                    </p>
                    <p class="mt-1 text-sm font-bold text-[#0F1B2D]">
                        @if ($managedUser->isSuspended())
                            {{ $managedUser->suspended_at->format('M j, Y g:i A') }}
                        @elseif ($managedUser->email_verified_at !== null)
                            Verified {{ $managedUser->email_verified_at->format('M j, Y') }}
                        @else
                            Unverified
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- User Listings --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold tracking-tight text-slate-900">
                    Listings ({{ $managedUser->listings_count }})
                </h2>
            </div>

            @if ($listings->isNotEmpty())
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                                <th class="py-3 pr-4">Listing</th>
                                <th class="px-4 py-3">Price</th>
                                <th class="px-4 py-3">Campus</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="py-3 pl-4 text-right">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($listings as $listing)
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="font-semibold text-slate-900">{{ $listing->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $listing->listing_id }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold text-slate-800">{{ $listing->price }}</td>
                                    <td class="px-4 py-3 text-xs text-slate-600">{{ $listing->campus_code }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ match ($listing->status) {
                                            'available' => 'bg-[#D7F6E4] text-[#006B4F]',
                                            'sold' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-rose-100 text-rose-700',
                                        } }}">
                                            {{ $listing->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 pl-4 text-right text-xs text-slate-500 whitespace-nowrap">
                                        {{ $listing->created_at?->format('M j, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="mt-3 text-sm text-slate-500">This user has not posted any listings.</p>
            @endif
        </div>
    </section>
@endsection
