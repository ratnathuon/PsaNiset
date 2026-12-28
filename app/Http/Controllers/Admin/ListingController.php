<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ListingController extends Controller
{
    /**
     * Display a paginated, searchable list of all marketplace listings.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $category = (string) $request->query('category', 'all');

        if (! in_array($status, ['all', Listing::STATUS_ACTIVE, Listing::STATUS_SOLD, Listing::STATUS_REMOVED], true)) {
            $status = 'all';
        }

        if (! array_key_exists($category, Listing::CATEGORIES)) {
            $category = 'all';
        }

        $query = Listing::query()->with(['user', 'removedBy']);

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';

            $query->where(function ($subQuery) use ($needle): void {
                $subQuery->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(listing_id) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(campus) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(campus_code) LIKE ?', [$needle])
                    ->orWhereHas('user', function ($userQuery) use ($needle): void {
                        $userQuery->whereRaw('LOWER(name) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(email) LIKE ?', [$needle]);
                    });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $listings = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.listings.index', [
            'listings' => $listings,
            'categories' => Listing::CATEGORIES,
            'filters' => [
                'q' => $search,
                'status' => $status,
                'category' => $category,
            ],
        ]);
    }

    /**
     * Display details for any listing, including removed ones and those from suspended users.
     */
    public function show(Listing $listing): View
    {
        $listing->load(['user', 'removedBy']);

        return view('admin.listings.show', [
            'listing' => $listing,
            'categoryLabel' => Listing::CATEGORIES[$listing->category] ?? Str::title($listing->category),
        ]);
    }

    /**
     * Display the edit form for a listing.
     */
    public function edit(Listing $listing): View
    {
        return view('admin.listings.edit', [
            'listing' => $listing,
            'categories' => collect(Listing::CATEGORIES)->except('all')->all(),
        ]);
    }

    /**
     * Update editable listing details while keeping price, price_numeric, and type consistent.
     */
    public function update(Request $request, Listing $listing): RedirectResponse
    {
        $validCategories = array_keys(collect(Listing::CATEGORIES)->except('all')->all());

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['sale', 'swap', 'free'])],
            'price' => ['required', 'string', 'max:50'],
            'retail_note' => ['nullable', 'string', 'max:255'],
            'campus' => ['required', 'string', 'max:150'],
            'campus_code' => ['required', 'string', 'max:50'],
            'category' => ['required', Rule::in($validCategories)],
            'condition' => ['required', 'string', 'max:100'],
            'condition_detail' => ['nullable', 'string', 'max:255'],
            'pickup_campus' => ['nullable', 'string', 'max:150'],
            'pickup_spot' => ['nullable', 'string', 'max:255'],
            'pickup_tip' => ['nullable', 'string', 'max:1000'],
            'payment_methods' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $type = $validated['type'];
        $rawPrice = trim($validated['price']);

        if ($type === 'sale') {
            if (! preg_match('/^\$?\s*(\d+)$/', $rawPrice, $matches) || (int) $matches[1] <= 0) {
                return back()
                    ->withErrors(['price' => 'Sale listings must have a positive whole-dollar price (e.g. $8).'])
                    ->withInput();
            }

            $priceNumeric = (int) $matches[1];
            $normalizedPrice = '$'.$priceNumeric;
            $normalizedBadge = 'Sale';
        } elseif ($type === 'swap') {
            if (Str::lower($rawPrice) !== 'swap') {
                return back()
                    ->withErrors(['price' => 'Swap listings must have a price of "Swap".'])
                    ->withInput();
            }

            $priceNumeric = 0;
            $normalizedPrice = 'Swap';
            $normalizedBadge = 'Swap';
        } else {
            if (Str::lower($rawPrice) !== 'free') {
                return back()
                    ->withErrors(['price' => 'Free listings must have a price of "Free".'])
                    ->withInput();
            }

            $priceNumeric = 0;
            $normalizedPrice = 'Free';
            $normalizedBadge = 'Free';
        }

        $listing->fill([
            'title' => $validated['title'],
            'type' => $type,
            'price' => $normalizedPrice,
            'price_numeric' => $priceNumeric,
            'retail_note' => $validated['retail_note'] ?? null,
            'badge' => $normalizedBadge,
            'campus' => $validated['campus'],
            'campus_code' => $validated['campus_code'],
            'category' => $validated['category'],
            'condition' => $validated['condition'],
            'condition_detail' => $validated['condition_detail'] ?? null,
            'pickup_campus' => $validated['pickup_campus'] ?? null,
            'pickup_spot' => $validated['pickup_spot'] ?? null,
            'pickup_tip' => $validated['pickup_tip'] ?? null,
            'payment_methods' => $validated['payment_methods'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);
        $listing->save();

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('status', 'Listing updated successfully.');
    }

    /**
     * Remove a listing and record the reason, previous status, admin, and timestamp.
     */
    public function remove(Request $request, Listing $listing): RedirectResponse
    {
        if ($listing->status === Listing::STATUS_REMOVED) {
            return back()->with('status', 'This listing is already removed.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $listing->previous_status = $listing->status;
        $listing->status = Listing::STATUS_REMOVED;
        $listing->removed_reason = $validated['reason'];
        $listing->removed_by = $request->user()->id;
        $listing->removed_at = now();
        $listing->save();

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('status', 'Listing has been removed.');
    }

    /**
     * Restore a removed listing back to the status it had before removal.
     */
    public function restore(Listing $listing): RedirectResponse
    {
        if ($listing->status !== Listing::STATUS_REMOVED) {
            return back()->with('status', 'This listing is not removed.');
        }

        $listing->status = $listing->previous_status ?: Listing::STATUS_ACTIVE;
        $listing->previous_status = null;
        $listing->removed_reason = null;
        $listing->removed_by = null;
        $listing->removed_at = null;
        $listing->save();

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('status', 'Listing has been restored.');
    }
}
