<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    /**
     * Display the browsable campus marketplace page.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'campus' => (string) $request->query('campus', 'all'),
            'category' => (string) $request->query('category', 'all'),
            'type' => (string) $request->query('type', 'all'),
            'sort' => (string) $request->query('sort', 'newest'),
        ];

        $totalCount = Listing::query()->active()->count();

        $query = Listing::query()->active()->with('user');

        if ($filters['q'] !== '') {
            $needle = '%'.Str::lower($filters['q']).'%';

            $query->where(function ($subQuery) use ($needle): void {
                $subQuery->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(campus) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(badge) LIKE ?', [$needle]);
            });
        }

        if ($filters['campus'] !== 'all') {
            $campus = Str::lower($filters['campus']);
            $campusPattern = '%'.$campus.'%';

            $query->where(function ($subQuery) use ($campus, $campusPattern): void {
                $subQuery->whereRaw('LOWER(campus_code) = ?', [$campus])
                    ->orWhereRaw('LOWER(campus) LIKE ?', [$campusPattern]);
            });
        }

        if ($filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if ($filters['type'] !== 'all') {
            $query->where('type', $filters['type']);
        }

        match ($filters['sort']) {
            'price_asc' => $query->orderBy('price_numeric')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price_numeric')->orderBy('id'),
            default => $query->latest('id'),
        };

        $items = $query->get()
            ->map(fn (Listing $listing): array => $listing->toMarketplaceArray(0))
            ->values();

        return view('marketplace.index', [
            'items' => $items,
            'totalCount' => $totalCount,
            'categories' => Listing::CATEGORIES,
            'campuses' => ['RUPP', 'ITC', 'NUM', 'AUPP', 'CADT', 'Norton'],
            'filters' => $filters,
        ]);
    }

    /**
     * Display the detail page for a single active campus marketplace listing.
     */
    public function show(string $slug): View
    {
        $listing = Listing::query()
            ->active()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedItems = Listing::query()
            ->active()
            ->with('user')
            ->where('id', '!=', $listing->id)
            ->latest('id')
            ->take(4)
            ->get()
            ->map(fn (Listing $entry): array => $entry->toMarketplaceArray(0))
            ->values();

        $hasOpenReport = auth()->check()
            ? Report::query()
                ->where('listing_id', $listing->id)
                ->where('reporter_id', auth()->id())
                ->open()
                ->exists()
            : false;

        return view('marketplace.show', [
            'item' => $listing->toMarketplaceArray(),
            'relatedItems' => $relatedItems,
            'hasOpenReport' => $hasOpenReport,
        ]);
    }
}
