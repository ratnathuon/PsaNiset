<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administration dashboard with live database counts and recent activity.
     */
    public function index(): View
    {
        $counts = [
            'total_users' => User::query()->count(),
            'suspended_users' => User::query()->whereNotNull('suspended_at')->count(),
            'active_listings' => Listing::query()->where('status', Listing::STATUS_ACTIVE)->count(),
            'hidden_active_listings' => Listing::query()
                ->where('status', Listing::STATUS_ACTIVE)
                ->whereHas('user', fn (Builder $query): Builder => $query->whereNotNull('suspended_at'))
                ->count(),
            'sold_listings' => Listing::query()->where('status', Listing::STATUS_SOLD)->count(),
            'removed_listings' => Listing::query()->where('status', Listing::STATUS_REMOVED)->count(),
            'open_reports' => Report::query()->open()->count(),
        ];

        $recentUsers = User::query()
            ->latest('id')
            ->take(5)
            ->get();

        $recentListings = Listing::query()
            ->with('user')
            ->latest('id')
            ->take(5)
            ->get();

        $recentReports = Report::query()
            ->with(['listing.user', 'reporter'])
            ->latest('id')
            ->take(5)
            ->get();

        $recentRemovals = Listing::query()
            ->with(['user', 'removedBy'])
            ->where('status', Listing::STATUS_REMOVED)
            ->latest('removed_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'counts' => $counts,
            'recentUsers' => $recentUsers,
            'recentListings' => $recentListings,
            'recentReports' => $recentReports,
            'recentRemovals' => $recentRemovals,
        ]);
    }
}
