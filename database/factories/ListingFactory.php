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
    public function definition(): array
    {
        $title = fake()->words(3, true);

        return [
            'user_id' => User::factory(),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 999999),
            'title' => Str::title($title),
            'description' => fake()->paragraph(),
            'type' => 'sale',
            'category' => 'books',
            'condition' => 'Good',
            'condition_detail' => 'Good',
            'price_minor' => 1000,
            'currency' => 'USD',
            'campus' => 'RUPP Campus',
            'campus_code' => 'RUPP',
            'status' => Listing::STATUS_ACTIVE,
            'published_at' => now(),
        ];
    }

    public function active(): static
    {
        return $this->available();
    }

    public function available(): static
    {
        return $this->state(fn (): array => [
            'status' => Listing::STATUS_ACTIVE,
            'published_at' => now(),
        ]);
    }

    public function sold(): static
    {
        return $this->state(fn (): array => ['status' => Listing::STATUS_SOLD]);
    }

    public function removed(): static
    {
        return $this->state(fn (): array => ['status' => Listing::STATUS_REMOVED]);
    }
}
