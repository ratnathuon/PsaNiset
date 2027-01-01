<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    /**
     * Display available campus marketplace listings.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'campus' => (string) $request->query('campus', 'all'),
            'category' => (string) $request->query('category', 'all'),
            'type' => (string) $request->query('type', 'all'),
            'sort' => (string) $request->query('sort', 'newest'),
            'seller' => (string) $request->query('seller', ''),
        ];

        $availableListings = Listing::query()->available();

        $listings = (clone $availableListings)
            ->with(['seller', 'photos'])
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $needle = '%'.$filters['q'].'%';

                $query->where(function (Builder $searchQuery) use ($needle): void {
                    $searchQuery
                        ->where('title', 'like', $needle)
                        ->orWhere('description', 'like', $needle)
                        ->orWhere('campus', 'like', $needle)
                        ->orWhere('category', 'like', $needle)
                        ->orWhere('type', 'like', $needle);
                });
            })
            ->when($filters['campus'] !== 'all', function (Builder $query) use ($filters): void {
                $campus = Str::lower($filters['campus']);

                $query->where(function (Builder $campusQuery) use ($campus): void {
                    $campusQuery
                        ->whereRaw('LOWER(campus_code) = ?', [$campus])
                        ->orWhereRaw('LOWER(campus) LIKE ?', ['%'.$campus.'%']);
                });
            })
            ->when($filters['category'] !== 'all', fn (Builder $query) => $query->where('category', $filters['category']))
            ->when($filters['type'] !== 'all', fn (Builder $query) => $query->where('type', $filters['type']))
            ->when(ctype_digit($filters['seller']), fn (Builder $query) => $query->where('user_id', (int) $filters['seller']))
            ->when($filters['sort'] === 'price_asc', function (Builder $query): void {
                $query->orderBy('currency')->orderByRaw('CASE WHEN price_minor IS NULL THEN 1 ELSE 0 END')->orderBy('price_minor')->orderBy('id');
            })
            ->when($filters['sort'] === 'price_desc', function (Builder $query): void {
                $query->orderBy('currency')->orderByRaw('CASE WHEN price_minor IS NULL THEN 1 ELSE 0 END')->orderByDesc('price_minor')->orderBy('id');
            })
            ->when(! in_array($filters['sort'], ['price_asc', 'price_desc'], true), fn (Builder $query) => $query->orderByDesc('published_at')->orderByDesc('id'))
            ->paginate(24)
            ->withQueryString()
            ->through(fn (Listing $listing): array => $this->toViewData($listing));

        return view('marketplace.index', [
            'items' => $listings,
            'totalCount' => $availableListings->count(),
            'categories' => $this->categories(),
            'campuses' => ['RUPP', 'ITC', 'NUM', 'AUPP', 'CADT', 'Norton'],
            'filters' => $filters,
        ]);
    }

    /**
     * Display one available campus marketplace listing.
     */
    public function show(string $slug): View
    {
        $listing = Listing::query()
            ->whereNotIn('status', ['draft', 'archived', Listing::STATUS_REMOVED])
            ->whereHas('seller', fn (Builder $sellerQuery) => $sellerQuery->whereNull('suspended_at'))
            ->with(['seller', 'photos'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedListings = Listing::query()
            ->available()
            ->with(['seller', 'photos'])
            ->where('campus_code', $listing->campus_code)
            ->where('id', '!=', $listing->getKey())
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('marketplace.show', [
            'item' => $this->toViewData($listing, true),
            'relatedItems' => $relatedListings->map(fn (Listing $relatedListing): array => $this->toViewData($relatedListing))->values(),
            'hasOpenReport' => auth()->check() && Report::query()
                ->where('listing_id', $listing->getKey())
                ->where('reporter_id', auth()->id())
                ->open()
                ->exists(),
        ]);
    }

    /**
     * Convert a listing and its relationships to the existing Blade view shape.
     *
     * @return array<string, mixed>
     */
    private function toViewData(Listing $listing, bool $includeSellerListingCount = false): array
    {
        $photos = $listing->photos->map(fn ($photo): array => [
            'src' => $photo->url(),
            'position' => 'object-center',
            'label' => $photo->alt_text ?: $listing->title,
        ])->all();

        if ($photos === []) {
            $photos[] = [
                'src' => asset('images/hero-campus.jpg'),
                'position' => 'object-center',
                'label' => $listing->title,
            ];
        }

        $price = match ($listing->type) {
            'free' => 'Free',
            'swap' => 'Swap',
            default => $this->formatPrice($listing->price_minor ?? 0, $listing->currency),
        };

        $sellerName = $listing->seller->name;
        $sellerInitials = collect(preg_split('/\s+/', trim($sellerName)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        return [
            'slug' => $listing->slug,
            'id' => $listing->getKey(),
            'listing_id' => '#PSN-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT),
            'posted_at' => 'Posted '.$listing->published_at?->diffForHumans(),
            'title' => $listing->title,
            'price' => $price,
            'currency' => $listing->currency,
            'price_numeric' => $listing->price_minor === null ? 0 : $listing->price_minor / ($listing->currency === 'USD' ? 100 : 1),
            'retail_note' => $listing->retail_note ?? '',
            'badge' => Str::title($listing->type),
            'type' => $listing->type,
            'status' => $listing->status,
            'campus' => $listing->campus,
            'campus_code' => $listing->campus_code,
            'category' => $listing->category,
            'category_label' => $this->categories()[$listing->category] ?? Str::title($listing->category),
            'condition' => $listing->condition,
            'condition_detail' => $listing->condition_detail ?: $listing->condition,
            'pickup_campus' => $listing->pickup_campus ?: $listing->campus,
            'pickup_spot' => $listing->pickup_spot ?: $listing->campus,
            'pickup_tip' => $listing->pickup_tip ?: 'Agree on a public campus meetup with the seller before pickup.',
            'payment_methods' => match ($listing->type) {
                'free' => 'Free Campus Pickup',
                'swap' => 'In-person Item Swap',
                default => 'Agree with the seller at meetup',
            },
            'description' => $listing->description,
            'swap_wanted' => $listing->swap_wanted,
            'image' => $photos[0]['src'],
            'photos' => $photos,
            'seller' => [
                'id' => $listing->seller->id,
                'name' => $sellerName,
                'initials' => $sellerInitials ?: 'S',
                'school_year' => collect([$listing->seller->university, $listing->seller->major])->filter()->implode(' · '),
                'member_since' => $listing->seller->created_at?->format('Y') ?: 'New member',
                'telegram_username' => $listing->seller->telegram_username,
                'telegram_public' => $listing->seller->telegram_public,
                'other_listings_count' => $includeSellerListingCount
                    ? $listing->seller->listings()->available()->where('id', '!=', $listing->getKey())->count()
                    : 0,
            ],
        ];
    }

    private function formatPrice(int $priceMinor, string $currency): string
    {
        if ($currency === 'KHR') {
            return '៛'.number_format($priceMinor);
        }

        $amount = $priceMinor / 100;
        $decimals = $priceMinor % 100 === 0 ? 0 : 2;

        return '$'.number_format($amount, $decimals);
    }

    /**
     * Get the marketplace filter categories.
     *
     * @return array<string, string>
     */
    private function categories(): array
    {
        return [
            'all' => 'All categories',
            'books' => 'Books & Study',
            'electronics' => 'Electronics',
            'dorm' => 'Dorm & Appliances',
            'clothing' => 'Clothing',
            'sports' => 'Sports & Fitness',
            'notes' => 'Notes & Gear',
            'freebies' => 'Freebies',
        ];
    }
}
