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

            ['Tiled self-con with kitchenette', 'Apatapiti Layout', ListingType::SelfCon, ListingArea::SouthGate, 120000, 7.2952, 5.1388, ['two-storey-house-accra', 'apartment-bedroom']],
            ['Budget shared room', 'Stateline Road', ListingType::SharedRoom, ListingArea::SouthGate, 40000, 7.2931, 5.1419, ['single-upper-room', 'student-room-nile-university']],
            ['Upstairs 1-bedroom flat', 'South gate market road', ListingType::OneBedroom, ListingArea::SouthGate, 210000, 7.2968, 5.1376, ['apartment-above-shop-accra', 'apartment-living-room']],
            ['Fenced self-con with borehole water', 'Apatapiti Second Junction', ListingType::SelfCon, ListingArea::SouthGate, 135000, 7.2915, 5.1362, ['house-front-accra', 'single-upper-room']],
            ['Shared room close to lecture halls', 'South gate', ListingType::SharedRoom, ListingArea::SouthGate, 55000, 7.2979, 5.1391, ['storey-building-ghana', 'student-room-nile-university']],
            ['Spacious 1-bedroom apartment', 'Stateline Estate', ListingType::OneBedroom, ListingArea::SouthGate, 260000, 7.2904, 5.1433, ['houses-katampe-hill-abuja', 'apartment-living-room']],
            ['Newly painted self-con', 'Apatapiti Close', ListingType::SelfCon, ListingArea::SouthGate, 95000, 7.2923, 5.1397, ['apartment-block-accra', 'apartment-bedroom']],
            ['Two-person room with wardrobe', 'Stateline back street', ListingType::SharedRoom, ListingArea::SouthGate, 60000, 7.2946, 5.1428, ['rooftop-terrace-accra', 'single-upper-room']],

            ['Self-con beside the bus stop', 'Road block bus stop', ListingType::SelfCon, ListingArea::RoadBlock, 100000, 7.2992, 5.1472, ['storey-building-ghana', 'apartment-bedroom']],
            ['Quiet 1-bedroom flat', 'Road block extension', ListingType::OneBedroom, ListingArea::RoadBlock, 190000, 7.3001, 5.1501, ['two-storey-house-accra', 'apartment-living-room']],
            ['Affordable room for sharing', 'Behind Road block market', ListingType::SharedRoom, ListingArea::RoadBlock, 42000, 7.2974, 5.1493, ['apartment-above-shop-accra', 'student-room-nile-university']],
            ['Self-con with private bathroom', 'Road block crescent', ListingType::SelfCon, ListingArea::RoadBlock, 110000, 7.3010, 5.1468, ['single-upper-room', 'apartment-bedroom']],
            ['Corner-piece 1-bedroom flat', 'Road block layout', ListingType::OneBedroom, ListingArea::RoadBlock, 245000, 7.2966, 5.1512, ['apartment-block-accra', 'apartment-living-room']],
            ['Large shared room', 'Road block lane', ListingType::SharedRoom, ListingArea::RoadBlock, 65000, 7.2988, 5.1520, ['house-front-accra', 'student-room-nile-university']],
            ['Compact self-con', 'Old Road block street', ListingType::SelfCon, ListingArea::RoadBlock, 80000, 7.3018, 5.1490, ['rooftop-terrace-accra', 'apartment-bedroom']],

            ['Self-con near the north gate', 'North gate junction', ListingType::SelfCon, ListingArea::NorthGate, 105000, 7.3122, 5.1359, ['apartment-block-accra', 'single-upper-room']],
            ['Furnished 1-bedroom flat', 'Aule Road', ListingType::OneBedroom, ListingArea::NorthGate, 285000, 7.3148, 5.1332, ['houses-katampe-hill-abuja', 'apartment-living-room']],
            ['Roomy shared apartment', 'North gate close', ListingType::SharedRoom, ListingArea::NorthGate, 70000, 7.3115, 5.1327, ['two-storey-house-accra', 'student-room-nile-university']],
            ['Self-con with balcony', 'Aule Layout', ListingType::SelfCon, ListingArea::NorthGate, 140000, 7.3162, 5.1348, ['rooftop-terrace-accra', 'apartment-bedroom']],
            ['Starter room for two', 'North gate market road', ListingType::SharedRoom, ListingArea::NorthGate, 48000, 7.3137, 5.1371, ['apartment-above-shop-accra', 'single-upper-room']],
            ['Family-style 1-bedroom flat', 'Aule Estate', ListingType::OneBedroom, ListingArea::NorthGate, 220000, 7.3171, 5.1314, ['house-front-accra', 'apartment-living-room']],
            ['Well-lit self-con', 'North gate crescent', ListingType::SelfCon, ListingArea::NorthGate, 90000, 7.3109, 5.1363, ['storey-building-ghana', 'apartment-bedroom']],

            ['Roadside self-con', 'Ilesha Road', ListingType::SelfCon, ListingArea::IleshaRoad, 75000, 7.3158, 5.1264, ['apartment-above-shop-accra', 'apartment-bedroom']],
            ['Shared room with reading space', 'Ibule Road', ListingType::SharedRoom, ListingArea::IleshaRoad, 40000, 7.3205, 5.1198, ['single-upper-room', 'student-room-nile-university']],
            ['Modern 1-bedroom flat', 'Ilesha Road Estate', ListingType::OneBedroom, ListingArea::IleshaRoad, 180000, 7.3183, 5.1231, ['apartment-block-accra', 'apartment-living-room']],
            ['Gated self-con', 'Aule Junction', ListingType::SelfCon, ListingArea::IleshaRoad, 115000, 7.3144, 5.1279, ['two-storey-house-accra', 'single-upper-room']],
            ['Low-cost room for two', 'Ibule Junction', ListingType::SharedRoom, ListingArea::IleshaRoad, 38000, 7.3231, 5.1172, ['storey-building-ghana', 'student-room-nile-university']],
            ['Detached 1-bedroom flat', 'Ilesha Road back street', ListingType::OneBedroom, ListingArea::IleshaRoad, 200000, 7.3170, 5.1210, ['houses-katampe-hill-abuja', 'apartment-bedroom']],
            ['Self-con with study corner', 'Ibule Layout', ListingType::SelfCon, ListingArea::IleshaRoad, 88000, 7.3217, 5.1215, ['house-front-accra', 'apartment-bedroom']],
            ['Top-floor shared room', 'Ilesha Road close', ListingType::SharedRoom, ListingArea::IleshaRoad, 52000, 7.3195, 5.1256, ['rooftop-terrace-accra', 'student-room-nile-university']],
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
