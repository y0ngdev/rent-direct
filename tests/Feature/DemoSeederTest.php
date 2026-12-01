<?php

use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

test('demo homes get credited photos', function () {
    Storage::fake('public');

    $this->seed(DatabaseSeeder::class);

    expect(Listing::count())->toBe(33);

    Listing::with('photos')->get()->each(function (Listing $listing) {
        expect($listing->photos)->toHaveCount(2)
            ->and($listing->description)->toContain('CC BY-SA 4.0');
        Storage::disk('public')->assertExists($listing->photos->pluck('path')->all());
    });
});

test('seeding again fills in missing photos without duplicating anything', function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    ListingPhoto::where('listing_id', Listing::min('id'))->delete();

    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(3)
        ->and(Listing::count())->toBe(33)
        ->and(ListingPhoto::count())->toBe(66);
});
