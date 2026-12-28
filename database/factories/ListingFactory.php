<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(3, 50);

        return [
            'user_id' => User::factory(),
            'listing_id' => '#PSN-'.fake()->unique()->numberBetween(1000, 9999),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'title' => Str::title($title),
            'price' => '$'.$price,
            'price_numeric' => $price,
            'retail_note' => 'Retail ~$'.($price * 3),
            'badge' => 'Sale',
            'type' => 'sale',
            'status' => Listing::STATUS_ACTIVE,
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'category' => 'books',
            'condition' => 'Good',
            'condition_detail' => 'Good condition',
            'pickup_campus' => 'RUPP - Main Campus',
            'pickup_spot' => 'Hun Sen Library Entrance',
            'pickup_tip' => 'Meet in a public campus area during daylight hours.',
            'payment_methods' => 'ABA Pay, KHQR, or Cash',
            'description' => fake()->sentence(12),
            'image_path' => 'images/item-calculus.jpg',
            'posted_label' => 'Posted recently',
            'seller_meta' => null,
        ];
    }

    /**
     * Indicate that the listing is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Listing::STATUS_ACTIVE,
        ]);
    }

    /**
     * Indicate that the listing is sold.
     */
    public function sold(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Listing::STATUS_SOLD,
        ]);
    }

    /**
     * Indicate that the listing is removed.
     */
    public function removed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Listing::STATUS_REMOVED,
        ]);
    }
}
