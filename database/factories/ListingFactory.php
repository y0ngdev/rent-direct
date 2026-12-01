<?php

namespace Database\Factories;

use App\Enums\ListingArea;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define a vacant listing owned by a verified landlord.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'landlord_id' => User::factory()->landlord()->verified(),
            'title' => fake()->randomElement(['Modern self-con room', 'Quiet flat near campus', 'Shared student room']),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(ListingType::cases()),
            'area' => fake()->randomElement(ListingArea::cases()),
            'address' => fake()->streetAddress(),
            'annual_rent' => fake()->numberBetween(4, 30) * 10000,
            'latitude' => fake()->randomFloat(5, 7.29, 7.32),
            'longitude' => fake()->randomFloat(5, 5.12, 5.15),
            'status' => ListingStatus::Available,
        ];
    }

    public function rented(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Rented,
        ]);
    }
}
