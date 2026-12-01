<?php

namespace Database\Factories;

use App\Enums\DealStatus;
use App\Models\Conversation;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    /**
     * Define a deal proposed by the conversation's student.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'proposed_by' => fn (array $attributes) => Conversation::query()->whereKey($attributes['conversation_id'])->firstOrFail()->student_id,
            'annual_rent' => fake()->numberBetween(4, 30) * 10000,
            'move_in_date' => now()->addMonth()->startOfDay(),
            'duration_months' => 12,
            'terms' => fake()->sentence(),
            'status' => DealStatus::Proposed,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DealStatus::Accepted,
            'responded_at' => now(),
        ]);
    }
}
