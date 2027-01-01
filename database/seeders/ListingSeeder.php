<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class ListingSeeder extends Seeder
{
    /**
     * Seed sample marketplace listings for local development.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Sample marketplace listings may only be seeded in local or testing environments.');
        }

        $sellerProfiles = [
            'Sokha Chan' => ['sokha.chan@rupp.edu.kh', 'Royal University of Phnom Penh (RUPP)', 'Computer Science'],
            'Dara Pich' => ['dara.pich@itc.edu.kh', 'Institute of Technology of Cambodia (ITC)', 'Electrical Engineering'],
            'Vicheka Nhem' => ['vicheka.nhem@cadt.edu.kh', 'Cambodia Academy of Digital Technology (CADT)', 'Software Engineering'],
            'Rithy Seng' => ['rithy.seng@rupp.edu.kh', 'Royal University of Phnom Penh (RUPP)', 'Biology'],
            'Sreypov Keo' => ['sreypov.keo@num.edu.kh', 'National University of Management (NUM)', 'Finance'],
            'Bora Meas' => ['bora.meas@itc.edu.kh', 'Institute of Technology of Cambodia (ITC)', 'Civil Engineering'],
            'Kalyan Ouk' => ['kalyan.ouk@norton.edu.kh', 'Norton University', 'Architecture'],
            'Piseth Heng' => ['piseth.heng@aupp.edu.kh', 'American University of Phnom Penh (AUPP)', 'Information Technology Management'],
            'Nita Chhim' => ['nita.chhim@rupp.edu.kh', 'Royal University of Phnom Penh (RUPP)', 'English'],
            'Sophal Lim' => ['sophal.lim@num.edu.kh', 'National University of Management (NUM)', 'Management'],
            'Vannak Prak' => ['vannak.prak@itc.edu.kh', 'Institute of Technology of Cambodia (ITC)', 'Mechanical Engineering'],
        ];

        $users = [];

        foreach ($sellerProfiles as $name => [$email, $university, $major]) {
            [$firstName, $lastName] = array_pad(explode(' ', $name, 2), 2, '');

            $users[$name] = User::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'name' => $name,
                    'university' => $university,
                    'major' => $major,
                    'password' => 'password',
                ],
            );
        }

        $listings = [
            ['Sokha Chan', 'Calculus Early Transcendentals', 'Used for Year 1 and Year 2 Calculus at RUPP. Clean hardcover binding with all chapters intact and no torn pages. Ideal for engineering, math, and computer science majors.', 'sale', 'books', 'Good', 'Good - Minimal pencil notes', 800, 'Retail about $45 - Save 82%', 'RUPP', 'Hun Sen Library Entrance', 'Meet near the library steps during class hours and flip through the chapters before confirming receipt.', 'images/item-calculus.jpg'],
            ['Dara Pich', 'Casio fx-991EX Scientific', 'Used for Engineering Math and Physics at ITC. Solar and battery dual power, crisp LCD display, all 552 functions tested and working. Includes protective slide-on hard case.', 'sale', 'electronics', 'Like new', 'Like new - Slide cover included', 900, 'Retail about $22 - Save 59%', 'ITC', 'ITC Main Building Lobby', 'Meet near the student study area during class hours and test the display and keys before confirming receipt.', 'images/item-calculator.jpg'],
            ['Vicheka Nhem', 'Lenovo ThinkPad X1 Carbon', 'Lightweight carbon-fiber student laptop used for coding labs and design projects. Fast SSD boot, clean matte display, great battery life, and includes original Lenovo charger.', 'sale', 'electronics', 'Like new', 'Like new - Original USB-C charger', 35000, 'Retail about $680 - Save 49%', 'CADT', 'CADT Innovation Center Lobby', 'Bring a USB drive or test keyboard, Wi-Fi, screen brightness, and battery cycle count in person.', 'images/item-laptop.jpg'],
            ['Rithy Seng', 'Badminton rackets pair', 'Lightweight carbon-frame badminton racket pair used for evening campus games.', 'swap', 'sports', 'Good', 'Good - Fresh grip tape wrapped', null, 'Open to textbook or gear swaps', 'RUPP', 'RUPP Sports Court Gate', 'Check frame tension and strings together on campus before confirming the swap.', 'images/item-badminton.jpg', 'English IELTS prep books, a desk lamp, or a USB hub'],
            ['Sreypov Keo', 'Rice cooker 1L', 'Compact 1L electric dorm rice cooker, great for one or two students. Includes measuring cup, power cable, and steaming tray. Moving back home after graduation.', 'sale', 'dorm', 'Good', 'Good - Inner pot clean and non-stick', 700, 'Retail about $24 - Save 71%', 'NUM', 'NUM Main Gate Bench', 'Inspect the power cord, inner bowl, and lid latch in daylight before paying.', 'images/item-rice-cooker.jpg'],
            ['Bora Meas', 'Advance Study Books Set', 'Complete three-book university science bundle covering Organic Chemistry, Molecular Biology, and Advanced Physics. Great reference set for foundation and sophomore exams.', 'sale', 'books', 'Good', 'Good - Bundle of 3 hardcover books', 500, 'Retail about $36 - Save 86%', 'ITC', 'ITC STEM Hall Courtyard', 'Quick daytime pickup between morning and afternoon lectures near the courtyard.', 'images/item-study-books.jpg'],
            ['Kalyan Ouk', 'Denim jacket size L', 'Classic medium-blue denim trucker jacket, size L with a relaxed campus fit. Worn only twice indoors with no stains, fading, or loose stitching.', 'sale', 'clothing', 'Like new', 'Like new - Washed and ready to wear', 600, 'Retail about $28 - Save 79%', 'Norton', 'Norton Student Courtyard', 'Meet at the main courtyard to check fit, buttons, and fabric condition.', 'images/item-denim-jacket.jpg'],
            ['Piseth Heng', 'Wireless headphones', 'Matte-black over-ear wireless headphones with long battery life and clear vocal audio for online lectures.', 'swap', 'electronics', 'Like new', 'Like new - Clean ear cushions', null, 'Open to study gear swaps', 'AUPP', 'AUPP Student Lounge', 'Pair over Bluetooth and test audio and buttons together at the lounge.', 'images/item-headphones.jpg', 'A mechanical keyboard or campus backpack'],
            ['Nita Chhim', 'Mini Desk Fan (USB)', 'Quiet white USB desk fan great for hot study afternoons in dorms or libraries. Giving it away free to a student who needs it!', 'free', 'freebies', 'Good', 'Good - Includes USB cable', 0, 'Community giveaway - $0', 'RUPP', 'RUPP Campus Canteen', 'Free pickup for fellow students - please message before heading over.', 'images/item-desk-fan.jpg'],
            ['Sophal Lim', 'General Edu Books Bundle', 'Stack of four general education textbooks passed down for incoming freshmen. Covers writing, critical thinking, economics, and history.', 'free', 'freebies', 'Good', 'Good - 4 foundation textbooks', 0, 'Community giveaway - $0', 'NUM', 'NUM Library Entrance', 'Bring a tote bag to carry all four hardcover books comfortably.', 'images/item-free-books.jpg'],
            ['Vannak Prak', 'Foldable study table', 'Light-wood foldable laptop floor table ideal for studying on a dorm bed or mat. Free to pick up before the end of the semester.', 'free', 'freebies', 'Gently used', 'Gently used - Sturdy folding legs', 0, 'Community giveaway - $0', 'ITC', 'ITC Student Hub', 'Easy to carry folded under your arm or on a motorbike rack.', 'images/item-study-table.jpg'],
        ];

        $campuses = [
            'RUPP' => ['RUPP Campus', 'RUPP - Main Campus'],
            'ITC' => ['ITC Campus', 'ITC - Main Campus'],
            'NUM' => ['NUM Campus', 'NUM - Central Campus'],
            'AUPP' => ['AUPP Campus', 'AUPP - Main Campus'],
            'CADT' => ['CADT Campus', 'CADT - Prek Leap Campus'],
            'Norton' => ['Norton Campus', 'Norton - Main Campus'],
        ];

        foreach ($listings as $index => $listingData) {
            [$sellerName, $title, $description, $type, $category, $condition, $conditionDetail, $priceMinor, $retailNote, $campusCode, $pickupSpot, $pickupTip, $image] = $listingData;
            [$campus, $pickupCampus] = $campuses[$campusCode];
            $slug = Str::slug($title);

            $listing = Listing::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $users[$sellerName]->id,
                    'title' => $title,
                    'description' => $description,
                    'type' => $type,
                    'swap_wanted' => $listingData[13] ?? null,
                    'category' => $category,
                    'condition' => $condition,
                    'condition_detail' => $conditionDetail,
                    'price_minor' => $priceMinor,
                    'currency' => 'USD',
                    'retail_note' => $retailNote,
                    'campus' => $campus,
                    'campus_code' => $campusCode,
                    'pickup_campus' => $pickupCampus,
                    'pickup_spot' => $pickupSpot,
                    'pickup_tip' => $pickupTip,
                    'status' => 'available',
                    'published_at' => now()->subHours($index * 3 + 2),
                ],
            );

            $listing->photos()->updateOrCreate(
                ['sort_order' => 0],
                ['path' => $image, 'alt_text' => $title],
            );
        }
    }
}
