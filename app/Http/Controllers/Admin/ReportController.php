<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the paginated admin reports review queue.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', Report::STATUS_OPEN);

        if (! in_array($status, ['all', Report::STATUS_OPEN, Report::STATUS_DISMISSED, Report::STATUS_ACTIONED], true)) {
            $status = Report::STATUS_OPEN;
        }

        $query = Report::query()->with(['listing.user', 'reporter', 'reviewedBy']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->latest('id')->paginate(15)->withQueryString();

        $counts = [
            'open' => Report::query()->open()->count(),
            'dismissed' => Report::query()->where('status', Report::STATUS_DISMISSED)->count(),
            'actioned' => Report::query()->where('status', Report::STATUS_ACTIONED)->count(),
            'all' => Report::query()->count(),
        ];

        return view('admin.reports.index', [
            'reports' => $reports,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Dismiss an open report without removing the listing.
     */
    public function dismiss(Request $request, Report $report): RedirectResponse
    {
        if ($report->status !== Report::STATUS_OPEN) {
            return back()->with('status', 'This report has already been reviewed.');
        }

        $validated = $request->validate([
            'resolution_note' => ['nullable', 'string', 'max:500'],
        ]);

        $report->status = Report::STATUS_DISMISSED;
        $report->reviewed_by = $request->user()->id;
        $report->reviewed_at = now();
        $report->resolution_note = $validated['resolution_note'] ?? null;
        $report->save();

        return back()->with('status', 'Report has been dismissed.');
    }

    /**
     * Remove the reported listing (using shared logic) and close the report.
     *
     * If the listing is already removed, closes this report without altering the listing.
     */
    public function removeListing(Request $request, Report $report): RedirectResponse
    {
        $admin = $request->user();
        abort_unless($admin instanceof User, 403);

        if ($report->status !== Report::STATUS_OPEN) {
            return back()->with('status', 'This report has already been reviewed.');
        }

        $listing = $report->listing;

        if ($listing && $listing->status === Listing::STATUS_REMOVED) {
            $validated = $request->validate([
                'reason' => ['nullable', 'string', 'max:500'],
            ]);

            $report->status = Report::STATUS_ACTIONED;
            $report->reviewed_by = $request->user()->id;
            $report->reviewed_at = now();
            $report->resolution_note = ($validated['reason'] ?? null) ?: 'Listing was already removed.';
            $report->save();

            return back()->with('status', 'Report closed. The listing was already removed.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if (! $listing) {
            $report->status = Report::STATUS_ACTIONED;
            $report->reviewed_by = $request->user()->id;
            $report->reviewed_at = now();
            $report->resolution_note = $validated['reason'];
            $report->save();

            return back()->with('status', 'Report closed.');
        }

        $removed = $listing->removeBy($admin, $validated['reason']);

        if (! $removed) {
            $report->status = Report::STATUS_ACTIONED;
            $report->reviewed_by = $request->user()->id;
            $report->reviewed_at = now();
            $report->resolution_note = $validated['reason'];
            $report->save();

            return back()->with('status', 'Report closed. The listing was already removed.');
        }

        return back()->with('status', 'Listing removed and all open reports marked as actioned.');
    }
}
