<?php

namespace Database\Seeders;

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed demo accounts and homes for local development. Every account uses
     * the password "password", so this refuses to run in production. Running it
     * again adds whatever is missing without duplicating accounts or homes.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Demo data is not seeded in production.');

            return;
        }

        User::query()->firstWhere('email', 'admin@example.com')
            ?? User::factory()->admin()->create(['name' => 'Demo Admin', 'email' => 'admin@example.com']);
        User::query()->firstWhere('email', 'student@example.com')
            ?? User::factory()->verified()->create(['name' => 'Demo Student', 'email' => 'student@example.com']);

        $landlord = User::query()->firstWhere('email', 'landlord@example.com')
            ?? User::factory()->landlord()->verified()->create(['name' => 'Demo Landlord', 'email' => 'landlord@example.com']);

        $homes = [
            ['Modern self-con room', 'Stateline Junction', ListingType::SelfCon, ListingArea::SouthGate, 85000, 7.2940, 5.1405, ['apartment-above-shop-accra', 'apartment-bedroom']],
            ['1-bedroom flat', 'Road block', ListingType::OneBedroom, ListingArea::RoadBlock, 230000, 7.2985, 5.1485, ['house-front-accra', 'apartment-living-room']],
            ['Shared room for 2 persons', 'North gate', ListingType::SharedRoom, ListingArea::NorthGate, 45000, 7.3130, 5.1345, ['student-room-nile-university', 'storey-building-ghana']],
        ];

        foreach ($homes as [$title, $address, $type, $area, $rent, $latitude, $longitude, $photos]) {
            $listing = $landlord->listings()->firstWhere('title', $title)
                ?? Listing::factory()->for($landlord, 'landlord')->create([
                    'title' => $title,
                    'address' => $address,
                    'type' => $type,
                    'area' => $area,
                    'annual_rent' => $rent,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ]);

            if ($listing->photos()->doesntExist()) {
                $this->addDemoPhotos($listing, $photos);
            }
        }
    }

    /**
     * Attach stand-in photos from the assets folder, crediting their authors as the licence requires.
     *
     * @param  array<int, string>  $names
     */
    private function addDemoPhotos(Listing $listing, array $names): void
    {
        $credits = collect(File::json(base_path('assets/credits.json')))->keyBy('file');
        $attributions = [];

        foreach ($names as $name) {
            $source = "assets/{$name}.jpg";
            $path = "listings/{$listing->id}/{$name}.jpg";

            Storage::disk('public')->put($path, File::get(base_path($source)));
            $listing->photos()->create(['path' => $path]);

            $attributions[] = $credits[$source]['credit'];
        }

        $listing->update([
            'description' => "Demo listing for local development. These details do not describe a real vacancy, and the photos show other buildings.\n\nPhotos: ".implode('; ', $attributions).'.',
        ]);
    }
}
