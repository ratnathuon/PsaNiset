<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'reporter_id' => User::factory(),
            'reason' => fake()->sentence(10),
            'status' => Report::STATUS_OPEN,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'resolution_note' => null,
        ];
    }

    /**
     * Indicate that the report has been dismissed.
     */
    public function dismissed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Report::STATUS_DISMISSED,
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Indicate that the report has been actioned.
     */
    public function actioned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Report::STATUS_ACTIONED,
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ]);
    }
}
