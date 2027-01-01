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
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categories = ['all' => 'All categories'] + Listing::CATEGORIES;
        $status = (string) $request->query('status', 'all');
        $category = (string) $request->query('category', 'all');
        $validStatuses = ['all', 'available', 'reserved', 'draft', 'sold', 'archived', Listing::STATUS_REMOVED];

        if (! in_array($status, $validStatuses, true)) {
            $status = 'all';
        }

        if (! array_key_exists($category, $categories)) {
            $category = 'all';
        }

        $query = Listing::query()->with(['user', 'removedBy', 'photos']);

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';

            $query->where(function ($listingsQuery) use ($needle, $search): void {
                $listingsQuery
                    ->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(campus) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(campus_code) LIKE ?', [$needle])
                    ->orWhereHas('seller', function ($sellerQuery) use ($needle): void {
                        $sellerQuery
                            ->whereRaw('LOWER(name) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(email) LIKE ?', [$needle]);
                    });

                if (ctype_digit($search)) {
                    $listingsQuery->orWhereKey((int) $search);
                }
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        return view('admin.listings.index', [
            'listings' => $query->latest('id')->paginate(15)->withQueryString(),
            'categories' => $categories,
            'filters' => ['q' => $search, 'status' => $status, 'category' => $category],
        ]);
    }

    public function show(Listing $listing): View
    {
        $listing->load(['user', 'removedBy', 'photos']);

        return view('admin.listings.show', [
            'listing' => $listing,
            'categoryLabel' => Listing::CATEGORIES[$listing->category] ?? Str::title($listing->category),
        ]);
    }

    public function edit(Listing $listing): View
    {
        return view('admin.listings.edit', [
            'listing' => $listing,
            'categories' => Listing::CATEGORIES,
        ]);
    }

    public function update(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(Listing::TYPES)],
            'price' => ['required', 'string', 'max:50'],
            'currency' => ['nullable', Rule::in(['USD', 'KHR'])],
            'retail_note' => ['nullable', 'string', 'max:255'],
            'campus' => ['required', 'string', 'max:150'],
            'campus_code' => ['required', 'string', 'max:40'],
            'category' => ['required', Rule::in(array_keys(Listing::CATEGORIES))],
            'condition' => ['required', Rule::in(Listing::CONDITIONS)],
            'condition_detail' => ['nullable', 'string', 'max:255'],
            'pickup_campus' => ['nullable', 'string', 'max:150'],
            'pickup_spot' => ['nullable', 'string', 'max:180'],
            'pickup_tip' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:10000'],
        ]);

        $currency = $validated['currency'] ?? $listing->currency;
        $priceMinor = $this->priceMinor($validated['type'], trim($validated['price']), $currency);

        if ($priceMinor === null && $validated['type'] === 'sale') {
            return back()
                ->withErrors(['price' => $currency === 'KHR'
                    ? 'Sale listings in KHR require a positive whole-number price.'
                    : 'Sale listings require a positive price with up to two decimal places.'])
                ->withInput();
        }

        $listing->fill([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'price_minor' => $priceMinor,
            'currency' => $currency,
            'retail_note' => $validated['retail_note'] ?? null,
            'campus' => $validated['campus'],
            'campus_code' => $validated['campus_code'],
            'category' => $validated['category'],
            'condition' => $validated['condition'],
            'condition_detail' => $validated['condition_detail'] ?? null,
            'pickup_campus' => $validated['pickup_campus'] ?? null,
            'pickup_spot' => $validated['pickup_spot'] ?? null,
            'pickup_tip' => $validated['pickup_tip'] ?? null,
            'description' => $validated['description'],
        ])->save();

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('status', 'Listing updated successfully.');
    }

    public function remove(Request $request, Listing $listing): RedirectResponse
    {
        if ($listing->status === Listing::STATUS_REMOVED) {
            return back()->with('status', 'This listing is already removed.');
        }

        $validated = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if (! $listing->removeBy($request->user(), $validated['reason'])) {
            return back()->with('status', 'This listing is already removed.');
        }

        return redirect()
            ->route('admin.listings.show', $listing)
            ->with('status', 'Listing has been removed.');
    }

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

    private function priceMinor(string $type, string $price, string $currency): ?int
    {
        if ($type === 'free') {
            return 0;
        }

        if ($type === 'swap') {
            return null;
        }

        if (! preg_match('/^\$?\s*(\d+)(?:\.(\d{1,2}))?$/', $price, $matches)) {
            return null;
        }

        $whole = (int) $matches[1];
        $fraction = $matches[2] ?? '';

        if ($currency === 'KHR' && $fraction !== '') {
            return null;
        }

        if ($currency === 'KHR') {
            return $whole > 0 ? $whole : null;
        }

        $priceMinor = ($whole * 100) + (int) str_pad($fraction, 2, '0');

        return $priceMinor > 0 ? $priceMinor : null;
    }
}
