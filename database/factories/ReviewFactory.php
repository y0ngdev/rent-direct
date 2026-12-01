<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define a review for an agreed deal.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'deal_id' => Deal::factory()->accepted(),
            'student_id' => fn (array $attributes) => Deal::query()->whereKey($attributes['deal_id'])->firstOrFail()->conversation->student_id,
            'landlord_id' => fn (array $attributes) => Deal::query()->whereKey($attributes['deal_id'])->firstOrFail()->conversation->listing->landlord_id,
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
        ];
    }
}
