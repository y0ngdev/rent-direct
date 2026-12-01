<?php

use App\Enums\DealStatus;
use App\Enums\ListingStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function listingInput(array $overrides = []): array
{
    return [
        'title' => 'Modern self-con room',
        'description' => 'A tiled room with running water and its own kitchen.',
        'type' => 'self-con',
        'area' => 'south-gate',
        'address' => 'Stateline Junction',
        'annual_rent' => '85000',
        'latitude' => '7.2940',
        'longitude' => '5.1405',
        ...$overrides,
    ];
}

test('a verified landlord publishes a home with photos', function () {
    Storage::fake('public');
    $landlord = User::factory()->landlord()->verified()->create();

    Livewire::actingAs($landlord)->test('pages::landlord.listing-form')
        ->set(listingInput())
        ->set('photos', [UploadedFile::fake()->image('room.jpg')])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('landlord.listings'));

    $listing = $landlord->listings()->sole();

    expect($listing->status)->toBe(ListingStatus::Available)
        ->and($listing->distance_km)->toBeGreaterThan(0.5)->toBeLessThan(2.5);
    Storage::disk('public')->assertExists($listing->photos()->sole()->path);
});

test('a listing needs real photos and a location in Akure', function () {
    $landlord = User::factory()->landlord()->verified()->create();

    Livewire::actingAs($landlord)->test('pages::landlord.listing-form')
        ->set(listingInput(['latitude' => '6.5244', 'longitude' => '3.3792']))
        ->call('save')
        ->assertHasErrors(['photos', 'latitude', 'longitude']);

    $this->assertDatabaseEmpty('listings');
});

test('an unverified landlord is sent to verification instead of the form', function () {
    Livewire::actingAs(User::factory()->landlord()->create())->test('pages::landlord.listing-form')
        ->assertRedirect(route('verification.edit'));
});

test('students cannot create listings', function () {
    $this->actingAs(User::factory()->verified()->create())
        ->get(route('landlord.listings.create'))
        ->assertForbidden();
});

test('a landlord cannot edit or change another landlord\'s listing', function () {
    $listing = Listing::factory()->create();
    $intruder = User::factory()->landlord()->verified()->create();

    $this->actingAs($intruder)
        ->get(route('landlord.listings.edit', $listing))
        ->assertForbidden();

    Livewire::actingAs($intruder)->test('pages::landlord.listings')
        ->call('markRented', $listing->id)
        ->assertNotFound();

    expect($listing->fresh()->status)->toBe(ListingStatus::Available);
});

test('marking a home rented declines the proposals still waiting', function () {
    $deal = Deal::factory()->create();
    $listing = $deal->conversation->listing;

    Livewire::actingAs($listing->landlord)->test('pages::landlord.listings')
        ->call('markRented', $listing->id);

    expect($listing->fresh()->status)->toBe(ListingStatus::Rented)
        ->and($deal->fresh()->status)->toBe(DealStatus::Declined);
});

test('deleting a listing removes its photos', function () {
    Storage::fake('public');
    $photo = ListingPhoto::factory()->create();
    Storage::disk('public')->put($photo->path, 'photo');

    Livewire::actingAs($photo->listing->landlord)->test('pages::landlord.listings')
        ->call('delete', $photo->listing_id);

    Storage::disk('public')->assertMissing($photo->path);
    $this->assertDatabaseEmpty('listings');
});

test('a listing with an agreed deal cannot be deleted', function () {
    $deal = Deal::factory()->accepted()->create();
    $listing = $deal->conversation->listing;

    Livewire::actingAs($listing->landlord)->test('pages::landlord.listings')
        ->call('delete', $listing->id)
        ->assertForbidden();

    $this->assertModelExists($listing);
});

test('the last photo of a listing cannot be removed', function () {
    $photo = ListingPhoto::factory()->create();

    Livewire::actingAs($photo->listing->landlord)->test('pages::landlord.listing-form', ['listing' => $photo->listing])
        ->call('removePhoto', $photo->id)
        ->assertHasErrors('photos');

    $this->assertModelExists($photo);
});

test('a conversation keeps a rented home visible to its student only', function () {
    $conversation = Conversation::factory()->for(Listing::factory()->rented())->create();
    $url = route('listings.show', $conversation->listing);

    $this->get($url)->assertNotFound();
    $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
    $this->actingAs($conversation->student)->get($url)->assertOk();
});
