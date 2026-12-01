<?php

namespace Database\Seeders;

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed demo accounts and homes for local development. Every account uses
     * the password "password", so this refuses to run in production.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Demo data is not seeded in production.');

            return;
        }

        User::factory()->admin()->create(['name' => 'Demo Admin', 'email' => 'admin@example.com']);
        User::factory()->verified()->create(['name' => 'Demo Student', 'email' => 'student@example.com']);

        $landlord = User::factory()->landlord()->verified()->create(['name' => 'Demo Landlord', 'email' => 'landlord@example.com']);

        $homes = [
            ['Modern self-con room', 'Stateline Junction', ListingType::SelfCon, ListingArea::SouthGate, 85000, 7.2940, 5.1405],
            ['1-bedroom flat', 'Road block', ListingType::OneBedroom, ListingArea::RoadBlock, 230000, 7.2985, 5.1485],
            ['Shared room for 2 persons', 'North gate', ListingType::SharedRoom, ListingArea::NorthGate, 45000, 7.3130, 5.1345],
        ];

        foreach ($homes as [$title, $address, $type, $area, $rent, $latitude, $longitude]) {
            Listing::factory()->for($landlord, 'landlord')->create([
                'title' => $title,
                'address' => $address,
                'description' => 'Demo listing for local development. These details do not describe a real vacancy.',
                'type' => $type,
                'area' => $area,
                'annual_rent' => $rent,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
        }
    }
}
