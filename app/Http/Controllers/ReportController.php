<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Store a new report against an active marketplace listing.
     */
    public function store(Request $request, string $slug): RedirectResponse
    {
        $listing = Listing::query()
            ->available()
            ->where('slug', $slug)
            ->firstOrFail();

        $user = $request->user();
        abort_unless($user !== null, 401);

        if ($listing->user_id === $user->id) {
            return back()->withErrors([
                'report_reason' => 'You cannot report your own listing.',
            ]);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [], [
            'reason' => 'report reason',
        ]);

        $hasDuplicate = Report::query()
            ->where('listing_id', $listing->id)
            ->where('reporter_id', $user->id)
            ->open()
            ->exists();

        if ($hasDuplicate) {
            return back()->withErrors([
                'report_reason' => 'You already have an open report for this listing.',
            ]);
        }

        $report = new Report(['reason' => $validated['reason']]);
        $report->listing_id = $listing->id;
        $report->reporter_id = $user->id;
        $report->status = Report::STATUS_OPEN;
        $report->save();

        return back()->with('status', 'Report submitted. An admin will review it shortly.');
    }
}
