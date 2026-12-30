<?php

namespace App\Http\Controllers;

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
        $catalog = $this->catalog();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'campus' => (string) $request->query('campus', 'all'),
            'category' => (string) $request->query('category', 'all'),
            'type' => (string) $request->query('type', 'all'),
            'sort' => (string) $request->query('sort', 'newest'),
        ];

        $items = collect($catalog)
            ->when($filters['q'] !== '', function ($collection) use ($filters) {
                $needle = Str::lower($filters['q']);

                return $collection->filter(function (array $item) use ($needle): bool {
                    return Str::contains(Str::lower($item['title']), $needle)
                        || Str::contains(Str::lower($item['campus']), $needle)
                        || Str::contains(Str::lower($item['category']), $needle)
                        || Str::contains(Str::lower($item['badge']), $needle);
                });
            })
            ->when($filters['campus'] !== 'all', function ($collection) use ($filters) {
                $campus = Str::lower($filters['campus']);

                return $collection->filter(
                    fn (array $item): bool => Str::lower($item['campus_code']) === $campus
                        || Str::contains(Str::lower($item['campus']), $campus)
                );
            })
            ->when($filters['category'] !== 'all', function ($collection) use ($filters) {
                return $collection->filter(
                    fn (array $item): bool => $item['category'] === $filters['category']
                );
            })
            ->when($filters['type'] !== 'all', function ($collection) use ($filters) {
                return $collection->filter(
                    fn (array $item): bool => $item['type'] === $filters['type']
                );
            });

        $items = match ($filters['sort']) {
            'price_asc' => $items->sortBy('price_numeric')->values(),
            'price_desc' => $items->sortByDesc('price_numeric')->values(),
            default => $items->values(),
        };

        return view('marketplace.index', [
            'items' => $items,
            'totalCount' => count($catalog),
            'categories' => $this->categories(),
            'campuses' => ['RUPP', 'ITC', 'NUM', 'AUPP', 'CADT', 'Norton'],
            'filters' => $filters,
        ]);
    }

    /**
     * Display the detail page for a single campus marketplace listing.
     */
    public function show(string $slug): View
    {
        $catalog = $this->catalog();

        $item = collect($catalog)->firstWhere('slug', $slug);

        if (! $item) {
            abort(404);
        }

        $relatedItems = collect($catalog)
            ->reject(fn (array $entry): bool => $entry['slug'] === $slug)
            ->take(4)
            ->values();

        return view('marketplace.show', [
            'item' => $item,
            'relatedItems' => $relatedItems,
        ]);
    }

    /**
     * Get the campus marketplace listing catalog.
     *
     * @return list<array<string, mixed>>
     */
    private function catalog(): array
    {
        $categories = $this->categories();

        $entries = [
            [
                'listing_id' => '#PSN-4821',
                'posted_at' => 'Posted 2 hours ago',
                'title' => 'Calculus Early Transcendentals',
                'price' => '$8',
                'price_numeric' => 8,
                'retail_note' => 'Retail ~$45 · Save 82%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'RUPP Campus',
                'campus_code' => 'RUPP',
                'category' => 'books',
                'condition' => 'Good',
                'condition_detail' => 'Good · Minimal pencil notes',
                'pickup_campus' => 'RUPP - Main Campus',
                'pickup_spot' => 'Hun Sen Library Entrance',
                'pickup_tip' => 'Meet near the library steps during class hours and flip through the chapters before confirming receipt.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Used for Year 1 & Year 2 Calculus at RUPP. Clean hardcover binding with all chapters intact and no torn pages. Ideal for engineering, math, and computer science majors.',
                'image' => asset('images/item-calculus.jpg'),
                'seller' => [
                    'name' => 'Sokha Chan',
                    'initials' => 'SC',
                    'school_year' => 'Royal University of Phnom Penh · Year 3 CS',
                    'reply_time' => 'Usually replies in 15 min',
                    'rating' => '4.9',
                    'reviews' => 12,
                    'deals' => 11,
                    'member_since' => '2024',
                    'other_listings_count' => 4,
                ],
            ],
            [
                'listing_id' => '#PSN-4834',
                'posted_at' => 'Posted 3 hours ago',
                'title' => 'Casio fx-991EX Scientific',
                'price' => '$9',
                'price_numeric' => 9,
                'retail_note' => 'Retail ~$22 · Save 59%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'ITC Campus',
                'campus_code' => 'ITC',
                'category' => 'electronics',
                'condition' => 'Like new',
                'condition_detail' => 'Like new · Slide cover included',
                'pickup_campus' => 'ITC - Main Campus',
                'pickup_spot' => 'ITC Main Building Lobby',
                'pickup_tip' => 'Meet near the student study area during class hours and test the display and keys before confirming receipt.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Used for Engineering Math & Physics at ITC. Solar + battery dual power, crisp LCD display, all 552 functions tested and working. Includes protective slide-on hard case.',
                'image' => asset('images/item-calculator.jpg'),
                'seller' => [
                    'name' => 'Dara Pich',
                    'initials' => 'DP',
                    'school_year' => 'Institute of Technology of Cambodia · Year 2 EE',
                    'reply_time' => 'Usually replies in 10 min',
                    'rating' => '4.8',
                    'reviews' => 9,
                    'deals' => 8,
                    'member_since' => '2024',
                    'other_listings_count' => 3,
                ],
            ],
            [
                'listing_id' => '#PSN-4850',
                'posted_at' => 'Posted 5 hours ago',
                'title' => 'Lenovo ThinkPad X1 Carbon',
                'price' => '$350',
                'price_numeric' => 350,
                'retail_note' => 'Retail ~$680 · Save 49%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'CADT Campus',
                'campus_code' => 'CADT',
                'category' => 'electronics',
                'condition' => 'Like new',
                'condition_detail' => 'Like new · Original USB-C charger',
                'pickup_campus' => 'CADT - Prek Leap Campus',
                'pickup_spot' => 'CADT Innovation Center Lobby',
                'pickup_tip' => 'Bring a USB drive or test keyboard, Wi-Fi, screen brightness, and battery cycle count in person.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Lightweight carbon-fiber student laptop used for coding labs and design projects. Fast SSD boot, clean matte display, great battery life, and includes original Lenovo charger.',
                'image' => asset('images/item-laptop.jpg'),
                'seller' => [
                    'name' => 'Vicheka Nhem',
                    'initials' => 'VN',
                    'school_year' => 'Cambodia Academy of Digital Technology · Year 4 SE',
                    'reply_time' => 'Usually replies in 20 min',
                    'rating' => '5.0',
                    'reviews' => 7,
                    'deals' => 6,
                    'member_since' => '2023',
                    'other_listings_count' => 2,
                ],
            ],
            [
                'listing_id' => '#PSN-4862',
                'posted_at' => 'Posted 6 hours ago',
                'title' => 'Badminton rackets pair',
                'price' => 'Swap',
                'price_numeric' => 0,
                'retail_note' => 'Open to textbook or gear swaps',
                'badge' => 'Swap',
                'type' => 'swap',
                'campus' => 'RUPP Campus',
                'campus_code' => 'RUPP',
                'category' => 'sports',
                'condition' => 'Good',
                'condition_detail' => 'Good · Fresh grip tape wrapped',
                'pickup_campus' => 'RUPP - Main Campus',
                'pickup_spot' => 'RUPP Sports Court Gate',
                'pickup_tip' => 'Check frame tension and strings together on campus before confirming the swap.',
                'payment_methods' => 'In-person Item Swap',
                'description' => 'Lightweight carbon-frame badminton racket pair used for evening campus games. Open to swapping for English IELTS prep books, a desk lamp, or a USB hub.',
                'image' => asset('images/item-badminton.jpg'),
                'seller' => [
                    'name' => 'Rithy Seng',
                    'initials' => 'RS',
                    'school_year' => 'Royal University of Phnom Penh · Year 2 BIO',
                    'reply_time' => 'Usually replies in 25 min',
                    'rating' => '4.7',
                    'reviews' => 5,
                    'deals' => 4,
                    'member_since' => '2025',
                    'other_listings_count' => 2,
                ],
            ],
            [
                'listing_id' => '#PSN-4875',
                'posted_at' => 'Posted 8 hours ago',
                'title' => 'Rice cooker 1L',
                'price' => '$7',
                'price_numeric' => 7,
                'retail_note' => 'Retail ~$24 · Save 71%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'NUM Campus',
                'campus_code' => 'NUM',
                'category' => 'dorm',
                'condition' => 'Good',
                'condition_detail' => 'Good · Inner pot clean & non-stick',
                'pickup_campus' => 'NUM - Central Campus',
                'pickup_spot' => 'NUM Main Gate Bench',
                'pickup_tip' => 'Inspect the power cord, inner bowl, and lid latch in daylight before paying.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Compact 1L electric dorm rice cooker—great for 1–2 students. Includes measuring cup, power cable, and steaming tray. Moving back home after graduation.',
                'image' => asset('images/item-rice-cooker.jpg'),
                'seller' => [
                    'name' => 'Sreypov Keo',
                    'initials' => 'SK',
                    'school_year' => 'National University of Management · Year 4 FIN',
                    'reply_time' => 'Usually replies in 15 min',
                    'rating' => '4.9',
                    'reviews' => 10,
                    'deals' => 9,
                    'member_since' => '2024',
                    'other_listings_count' => 5,
                ],
            ],
            [
                'listing_id' => '#PSN-4888',
                'posted_at' => 'Posted 1 day ago',
                'title' => 'Advance Study Books Set',
                'price' => '$5',
                'price_numeric' => 5,
                'retail_note' => 'Retail ~$36 · Save 86%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'ITC Campus',
                'campus_code' => 'ITC',
                'category' => 'books',
                'condition' => 'Good',
                'condition_detail' => 'Good · Bundle of 3 hardcover books',
                'pickup_campus' => 'ITC - Main Campus',
                'pickup_spot' => 'ITC STEM Hall Courtyard',
                'pickup_tip' => 'Quick daytime pickup between morning and afternoon lectures near the courtyard.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Complete 3-book university science bundle covering Organic Chemistry, Molecular Biology, and Advanced Physics. Great reference set for foundation and sophomore exams.',
                'image' => asset('images/item-study-books.jpg'),
                'seller' => [
                    'name' => 'Bora Meas',
                    'initials' => 'BM',
                    'school_year' => 'Institute of Technology of Cambodia · Year 3 CE',
                    'reply_time' => 'Usually replies in 30 min',
                    'rating' => '4.8',
                    'reviews' => 6,
                    'deals' => 6,
                    'member_since' => '2024',
                    'other_listings_count' => 3,
                ],
            ],
            [
                'listing_id' => '#PSN-4901',
                'posted_at' => 'Posted 1 day ago',
                'title' => 'Denim jacket size L',
                'price' => '$6',
                'price_numeric' => 6,
                'retail_note' => 'Retail ~$28 · Save 79%',
                'badge' => 'Sale',
                'type' => 'sale',
                'campus' => 'Norton Campus',
                'campus_code' => 'Norton',
                'category' => 'clothing',
                'condition' => 'Like new',
                'condition_detail' => 'Like new · Washed & ready to wear',
                'pickup_campus' => 'Norton - Main Campus',
                'pickup_spot' => 'Norton Student Courtyard',
                'pickup_tip' => 'Meet at the main courtyard to check fit, buttons, and fabric condition.',
                'payment_methods' => 'ABA Pay, KHQR, or Cash',
                'description' => 'Classic medium-blue denim trucker jacket, size L (relaxed campus fit). Worn only twice indoors—no stains, fading, or loose stitching.',
                'image' => asset('images/item-denim-jacket.jpg'),
                'seller' => [
                    'name' => 'Kalyan Ouk',
                    'initials' => 'KO',
                    'school_year' => 'Norton University · Year 3 ARCH',
                    'reply_time' => 'Usually replies in 12 min',
                    'rating' => '4.9',
                    'reviews' => 8,
                    'deals' => 7,
                    'member_since' => '2024',
                    'other_listings_count' => 2,
                ],
            ],
            [
                'listing_id' => '#PSN-4914',
                'posted_at' => 'Posted 2 days ago',
                'title' => 'Wireless headphones',
                'price' => 'Swap',
                'price_numeric' => 0,
                'retail_note' => 'Open to study gear swaps',
                'badge' => 'Swap',
                'type' => 'swap',
                'campus' => 'AUPP Campus',
                'campus_code' => 'AUPP',
                'category' => 'electronics',
                'condition' => 'Like new',
                'condition_detail' => 'Like new · Clean ear cushions',
                'pickup_campus' => 'AUPP - Main Campus',
                'pickup_spot' => 'AUPP Student Lounge',
                'pickup_tip' => 'Pair over Bluetooth and test audio + buttons together at the lounge.',
                'payment_methods' => 'In-person Item Swap',
                'description' => 'Matte-black over-ear wireless headphones with long battery life and clear vocal audio for online lectures. Happy to swap for a mechanical keyboard or campus backpack.',
                'image' => asset('images/item-headphones.jpg'),
                'seller' => [
                    'name' => 'Piseth Heng',
                    'initials' => 'PH',
                    'school_year' => 'American University of Phnom Penh · Year 2 ITM',
                    'reply_time' => 'Usually replies in 18 min',
                    'rating' => '5.0',
                    'reviews' => 4,
                    'deals' => 4,
                    'member_since' => '2025',
                    'other_listings_count' => 1,
                ],
            ],
            [
                'listing_id' => '#PSN-4926',
                'posted_at' => 'Posted 2 days ago',
                'title' => 'Mini Desk Fan (USB)',
                'price' => 'Free',
                'price_numeric' => 0,
                'retail_note' => 'Community giveaway · $0',
                'badge' => 'Free',
                'type' => 'free',
                'campus' => 'RUPP Campus',
                'campus_code' => 'RUPP',
                'category' => 'freebies',
                'condition' => 'Good',
                'condition_detail' => 'Good · Includes USB cable',
                'pickup_campus' => 'RUPP - Main Campus',
                'pickup_spot' => 'RUPP Campus Canteen',
                'pickup_tip' => 'Free pickup for fellow students—please message before heading over.',
                'payment_methods' => 'Free Campus Pickup',
                'description' => 'Quiet white USB desk fan great for hot study afternoons in dorms or libraries. Giving it away free to a student who needs it!',
                'image' => asset('images/item-desk-fan.jpg'),
                'seller' => [
                    'name' => 'Nita Chhim',
                    'initials' => 'NC',
                    'school_year' => 'Royal University of Phnom Penh · Year 4 ENG',
                    'reply_time' => 'Usually replies in 10 min',
                    'rating' => '5.0',
                    'reviews' => 11,
                    'deals' => 11,
                    'member_since' => '2023',
                    'other_listings_count' => 2,
                ],
            ],
            [
                'listing_id' => '#PSN-4938',
                'posted_at' => 'Posted 3 days ago',
                'title' => 'General Edu Books Bundle',
                'price' => 'Free',
                'price_numeric' => 0,
                'badge' => 'Free',
                'retail_note' => 'Community giveaway · $0',
                'type' => 'free',
                'campus' => 'NUM Campus',
                'campus_code' => 'NUM',
                'category' => 'freebies',
                'condition' => 'Good',
                'condition_detail' => 'Good · 4 foundation textbooks',
                'pickup_campus' => 'NUM - Central Campus',
                'pickup_spot' => 'NUM Library Entrance',
                'pickup_tip' => 'Bring a tote bag to carry all 4 hardcover books comfortably.',
                'payment_methods' => 'Free Campus Pickup',
                'description' => 'Stack of 4 general education textbooks passed down for incoming freshmen. Covers writing, critical thinking, economics, and history.',
                'image' => asset('images/item-free-books.jpg'),
                'seller' => [
                    'name' => 'Sophal Lim',
                    'initials' => 'SL',
                    'school_year' => 'National University of Management · Year 4 MGT',
                    'reply_time' => 'Usually replies in 22 min',
                    'rating' => '4.9',
                    'reviews' => 6,
                    'deals' => 6,
                    'member_since' => '2024',
                    'other_listings_count' => 1,
                ],
            ],
            [
                'listing_id' => '#PSN-4950',
                'posted_at' => 'Posted 4 days ago',
                'title' => 'Foldable study table',
                'price' => 'Free',
                'price_numeric' => 0,
                'retail_note' => 'Community giveaway · $0',
                'badge' => 'Free',
                'type' => 'free',
                'campus' => 'ITC Campus',
                'campus_code' => 'ITC',
                'category' => 'freebies',
                'condition' => 'Gently used',
                'condition_detail' => 'Gently used · Sturdy folding legs',
                'pickup_campus' => 'ITC - Main Campus',
                'pickup_spot' => 'ITC Student Hub',
                'pickup_tip' => 'Easy to carry folded under your arm or on a motorbike rack.',
                'payment_methods' => 'Free Campus Pickup',
                'description' => 'Light-wood foldable laptop floor table ideal for studying on a dorm bed or mat. Free to pick up before the end of the semester.',
                'image' => asset('images/item-study-table.jpg'),
                'seller' => [
                    'name' => 'Vannak Prak',
                    'initials' => 'VP',
                    'school_year' => 'Institute of Technology of Cambodia · Year 4 ME',
                    'reply_time' => 'Usually replies in 15 min',
                    'rating' => '4.8',
                    'reviews' => 5,
                    'deals' => 5,
                    'member_since' => '2024',
                    'other_listings_count' => 2,
                ],
            ],
        ];

        return array_map(function (array $entry) use ($categories): array {
            $entry['slug'] = Str::slug($entry['title']);
            $entry['category_label'] = $categories[$entry['category']] ?? Str::title($entry['category']);
            $entry['photos'] = [
                ['src' => $entry['image'], 'position' => 'object-center', 'label' => 'Front view'],
                ['src' => $entry['image'], 'position' => 'object-top scale-110', 'label' => 'Close-up top'],
                ['src' => $entry['image'], 'position' => 'object-bottom scale-110', 'label' => 'Detail view'],
            ];

            return $entry;
        }, $entries);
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
