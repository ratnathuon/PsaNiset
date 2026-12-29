<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ListingController extends Controller
{
    /**
     * Display listings owned by the signed-in seller.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Listing::class);

        $status = request()->query('status', 'all');
        $statuses = ['available', 'reserved', 'draft', 'sold', 'archived'];

        $listings = request()->user()->listings()
            ->with('photos')
            ->when(in_array($status, $statuses, true), fn ($query) => $query->where('status', $status))
            ->orderByRaw("CASE status WHEN 'available' THEN 0 WHEN 'reserved' THEN 1 WHEN 'draft' THEN 2 WHEN 'sold' THEN 3 ELSE 4 END")
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', [
            'listings' => $listings,
            'status' => in_array($status, $statuses, true) ? $status : 'all',
            'statuses' => [
                'all' => 'All listings',
                'available' => 'Available',
                'reserved' => 'Reserved',
                'draft' => 'Drafts',
                'sold' => 'Sold',
                'archived' => 'Deleted',
            ],
        ]);
    }

    /**
     * Show the listing creation form.
     */
    public function create(): View
    {
        $this->authorize('create', Listing::class);

        return view('listings.form', [
            'listing' => null,
            'categories' => Listing::CATEGORIES,
            'campuses' => Listing::CAMPUSES,
            'conditions' => Listing::CONDITIONS,
            'canPublish' => request()->user()->canPublishListings(),
        ]);
    }

    /**
     * Store a new listing as a draft or publish it.
     */
    public function store(ListingRequest $request): RedirectResponse
    {
        $this->authorize('create', Listing::class);

        $validated = $request->validated();
        $intent = $validated['intent'];
        $user = $request->user();

        if ($intent === 'publish' && ! $user->canPublishListings()) {
            return back()->withInput()->withErrors([
                'verification' => 'Student verification is required before a listing can be published. Save it as a draft while verification is pending.',
            ]);
        }

        $listing = new Listing($this->listingAttributes($validated, $intent));
        $listing->seller()->associate($user);
        $storedPaths = [];

        try {
            DB::transaction(function () use ($listing, $request, &$storedPaths): void {
                $listing->save();
                $this->storePhotos($listing, $request->file('images', []), $storedPaths);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('my.listings.index')
            ->with('status', $intent === 'publish' ? 'Your listing is live.' : 'Your listing was saved as a draft.');
    }

    /**
     * Show the edit form for a seller-owned listing.
     */
    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        $listing->load('photos');

        return view('listings.form', [
            'listing' => $listing,
            'categories' => Listing::CATEGORIES,
            'campuses' => Listing::CAMPUSES,
            'conditions' => Listing::CONDITIONS,
            'canPublish' => request()->user()->canPublishListings(),
        ]);
    }

    /**
     * Update a seller-owned listing and its photos.
     */
    public function update(ListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        $validated = $request->validated();
        $intent = $validated['intent'];
        $user = $request->user();

        if ($intent === 'publish' && ! $user->canPublishListings()) {
            return back()->withInput()->withErrors([
                'verification' => 'Student verification is required before a listing can be published. Save it as a draft while verification is pending.',
            ]);
        }

        $removePhotoIds = $validated['remove_photos'] ?? [];
        $newPhotos = $request->file('images', []);
        $remainingPhotoCount = $listing->photos()
            ->when($removePhotoIds !== [], fn ($query) => $query->whereNotIn('id', $removePhotoIds))
            ->count();

        if ($remainingPhotoCount + count($newPhotos) < 1) {
            throw ValidationException::withMessages([
                'images' => 'Keep at least one photo on your listing.',
            ]);
        }

        if ($remainingPhotoCount + count($newPhotos) > 5) {
            throw ValidationException::withMessages([
                'images' => 'A listing can have up to five photos.',
            ]);
        }

        $removedPaths = [];
        $storedPaths = [];

        try {
            DB::transaction(function () use ($listing, $validated, $intent, $removePhotoIds, $newPhotos, &$removedPaths, &$storedPaths): void {
                $attributes = $this->listingAttributes($validated, $intent);

                if ($intent === 'publish' && $listing->published_at !== null) {
                    $attributes['published_at'] = $listing->published_at;
                }

                $listing->fill($attributes)->save();

                if ($removePhotoIds !== []) {
                    $photosToRemove = $listing->photos()->whereIn('id', $removePhotoIds)->get();

                    foreach ($photosToRemove as $photo) {
                        $removedPaths[] = $photo->path;
                        $photo->delete();
                    }
                }

                $this->storePhotos($listing, $newPhotos, $storedPaths);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        Storage::disk('public')->delete($removedPaths);

        return redirect()
            ->route('my.listings.index')
            ->with('status', $intent === 'publish' ? 'Your listing was updated and is live.' : 'Your listing was saved as a draft.');
    }

    /**
     * Delete a seller-owned listing from the marketplace while preserving history.
     */
    public function destroy(Listing $listing): RedirectResponse
    {
        $this->authorize('delete', $listing);

        $listing->update(['status' => 'archived']);

        return redirect()
            ->route('my.listings.index')
            ->with('status', 'Your listing was deleted from the marketplace. Its history and photos are preserved in deleted listings.');
    }

    /**
     * Mark a listing sold outside the marketplace.
     */
    public function markSold(Listing $listing): RedirectResponse
    {
        $this->authorize('markSold', $listing);

        $updated = Listing::query()
            ->whereKey($listing->getKey())
            ->where('user_id', request()->user()->getKey())
            ->where('status', 'available')
            ->update(['status' => 'sold', 'updated_at' => now()]);

        if ($updated !== 1) {
            return redirect()
                ->route('my.listings.index')
                ->with('error', 'This listing is no longer available to mark as sold. Refresh your listings and try again.');
        }

        return redirect()
            ->route('my.listings.index')
            ->with('status', 'Your listing was marked as sold.');
    }

    /**
     * Build normalized database values from validated form data.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function listingAttributes(array $validated, string $intent): array
    {
        $campusCode = $validated['campus_code'];
        $publishedAt = $intent === 'publish' ? now() : null;

        return [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'swap_wanted' => $validated['type'] === 'swap' ? $validated['swap_wanted'] : null,
            'category' => $validated['category'],
            'condition' => $validated['condition'],
            'condition_detail' => $validated['condition'],
            'price_minor' => $this->priceMinor($validated),
            'currency' => $validated['currency'],
            'retail_note' => $validated['retail_note'] ?? null,
            'campus' => Listing::CAMPUSES[$campusCode],
            'campus_code' => $campusCode,
            'pickup_campus' => Listing::PICKUP_CAMPUSES[$campusCode],
            'pickup_spot' => $validated['pickup_spot'],
            'pickup_tip' => $validated['pickup_tip'] ?? null,
            'status' => $intent === 'publish' ? 'available' : 'draft',
            'published_at' => $publishedAt,
        ];
    }

    /**
     * Convert a human-readable amount to the stored currency's smallest unit.
     *
     * @param  array<string, mixed>  $validated
     */
    private function priceMinor(array $validated): ?int
    {
        if ($validated['type'] === 'free') {
            return 0;
        }

        if ($validated['type'] === 'swap') {
            return null;
        }

        $price = (string) $validated['price'];

        if ($validated['currency'] === 'KHR') {
            return (int) $price;
        }

        [$whole, $fraction] = array_pad(explode('.', $price, 2), 2, '');
        $cents = str_pad(substr($fraction, 0, 2), 2, '0');

        return ((int) $whole * 100) + (int) $cents;
    }

    /**
     * Store validated listing photo uploads and register their paths.
     *
     * @param  list<UploadedFile>  $photos
     * @param  list<string>  $storedPaths
     */
    private function storePhotos(Listing $listing, array $photos, array &$storedPaths): void
    {
        $nextSortOrder = (int) ($listing->photos()->max('sort_order') ?? -1) + 1;

        foreach ($photos as $photo) {
            $path = $photo->store('listings', 'public');

            if ($path === false) {
                throw new \RuntimeException('The listing photo could not be stored.');
            }

            $storedPaths[] = $path;

            $listing->photos()->create([
                'path' => $path,
                'alt_text' => $listing->title,
                'sort_order' => $nextSortOrder,
            ]);

            $nextSortOrder++;
        }
    }
}
