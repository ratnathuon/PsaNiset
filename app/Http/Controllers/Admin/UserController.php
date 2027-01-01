<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a paginated, searchable list of user accounts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        if (! in_array($status, ['all', 'active', 'suspended'], true)) {
            $status = 'all';
        }

        $query = User::query()->withCount('listings');

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';

            $query->where(function ($subQuery) use ($needle): void {
                $subQuery->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(university, \'\')) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(major, \'\')) LIKE ?', [$needle]);
            });
        }

        if ($status === 'active') {
            $query->whereNull('suspended_at');
        } elseif ($status === 'suspended') {
            $query->whereNotNull('suspended_at');
        }

        $users = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Display the details for a single user account.
     */
    public function show(User $user): View
    {
        $user->loadCount('listings');

        $listings = $user->listings()
            ->latest('id')
            ->get();

        return view('admin.users.show', [
            'managedUser' => $user,
            'listings' => $listings,
        ]);
    }

    /**
     * Suspend the given user account.
     */
    public function suspend(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot suspend your own account.']);
        }

        if (! $user->isSuspended()) {
            $user->suspended_at = now();
            $user->save();
        }

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }

        return back()->with('status', "{$user->name} has been suspended.");
    }

    /**
     * Reactivate the given suspended user account.
     */
    public function reactivate(User $user): RedirectResponse
    {
        if ($user->isSuspended()) {
            $user->suspended_at = null;
            $user->save();
        }

        return back()->with('status', "{$user->name} has been reactivated.");
    }
}
