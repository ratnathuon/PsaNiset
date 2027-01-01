@extends('layouts.app')

@section('title', 'Manage Users — Admin — PsaNisit')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#026B4A]"
                    >
                        <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                        <span>Back to Admin Dashboard</span>
                    </a>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Manage Users
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Search student and admin accounts, view details, and manage account suspension.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EFF4FD] px-3.5 py-1.5 text-xs font-semibold text-slate-700 tabular-nums">
                    <x-lucide-users class="h-3.5 w-3.5 text-[#026B4A]" aria-hidden="true" />
                    <span>{{ $users->total() }} {{ $users->total() === 1 ? 'user' : 'users' }}</span>
                </span>
            </div>

            @if ($errors->has('user'))
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 sm:text-sm">
                    {{ $errors->first('user') }}
                </div>
            @endif

            {{-- Search & Status Filter --}}
            <div class="mt-6 flex flex-col gap-3 border-b border-slate-200/80 pb-5 sm:flex-row sm:items-center sm:justify-between">
                @php
                    $statusTabs = [
                        'all' => 'All',
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                    ];
                @endphp

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($statusTabs as $statusKey => $label)
                        @php
                            $isActiveTab = $filters['status'] === $statusKey;
                            $tabParams = array_filter([
                                'status' => $statusKey === 'all' ? null : $statusKey,
                                'q' => $filters['q'] !== '' ? $filters['q'] : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('admin.users.index', $tabParams) }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $isActiveTab ? 'bg-[#026B4A] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-700 hover:border-emerald-300 hover:text-[#026B4A]' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                    @if ($filters['status'] !== 'all')
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                    @endif

                    <div class="relative flex-1 sm:w-72">
                        <x-lucide-search class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true" />
                        <input
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            aria-label="Search users"
                            placeholder="Name, email, university..."
                            class="w-full rounded-full border border-slate-200 bg-white py-2 pr-4 pl-9 text-xs text-slate-900 placeholder:text-slate-400 focus:border-[#026B4A] focus:outline-none sm:text-sm"
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#026B4A] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#02553B] sm:text-sm"
                    >
                        Search
                    </button>

                    @if ($filters['q'] !== '' || $filters['status'] !== 'all')
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="inline-flex shrink-0 items-center rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            {{-- Users Table --}}
            @if ($users->isNotEmpty())
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                                <th class="py-3 pr-4">User</th>
                                <th class="px-4 py-3">University / Major</th>
                                <th class="px-4 py-3">Role</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Listings</th>
                                <th class="px-4 py-3">Joined</th>
                                <th class="py-3 pl-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $managedUser)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-2.5">
                                            <div>
                                                <a
                                                    href="{{ route('admin.users.show', $managedUser) }}"
                                                    class="font-semibold text-slate-900 hover:text-[#026B4A] hover:underline"
                                                >
                                                    {{ $managedUser->name }}
                                                </a>
                                                @if ($managedUser->id === auth()->id())
                                                    <span class="ml-1.5 rounded-full bg-[#EFF4FD] px-2 py-0.5 text-[10px] font-bold text-slate-600">You</span>
                                                @endif
                                                <p class="text-xs text-slate-500">{{ $managedUser->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600">
                                        <p class="font-medium text-slate-800">{{ $managedUser->university ?: '—' }}</p>
                                        @if ($managedUser->major)
                                            <p class="text-slate-500">{{ $managedUser->major }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ $managedUser->role === 'admin' ? 'bg-[#003C2D] text-white' : 'bg-[#EFF4FD] text-slate-700' }}">
                                            {{ $managedUser->role }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if ($managedUser->isSuspended())
                                            <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                                Suspended
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-[#D7F6E4] px-2.5 py-0.5 text-[11px] font-bold text-[#006B4F]">
                                                Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right text-xs font-semibold text-slate-700 tabular-nums">
                                        {{ $managedUser->listings_count }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $managedUser->created_at?->format('M j, Y') }}
                                    </td>
                                    <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.users.show', $managedUser) }}"
                                                class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                                            >
                                                View
                                            </a>

                                            @if ($managedUser->id !== auth()->id())
                                                @if ($managedUser->isSuspended())
                                                    <form method="POST" action="{{ route('admin.users.reactivate', $managedUser) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center rounded-full bg-[#026B4A] px-3 py-1 text-xs font-semibold text-white transition hover:bg-[#02553B]"
                                                        >
                                                            Reactivate
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.users.suspend', $managedUser) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                                        >
                                                            Suspend
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="mt-6 border-t border-slate-200/80 pt-5">
                        {{ $users->links() }}
                    </div>
                @endif
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-[#026B4A]">
                        <x-lucide-search class="h-5 w-5" aria-hidden="true" />
                    </span>
                    <h2 class="mt-3 text-sm font-bold text-slate-900">No users matched your filters</h2>
                    <p class="mt-1 text-xs text-slate-500">Try clearing your search or switching back to all users.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
