<?php

use App\Jobs\SendVacancyAlerts;
use App\Models\Listing;
use App\Models\SavedSearch;
use App\Models\User;
use App\Notifications\NewMatchingListing;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

test('a student saves a vacancy alert from their search filters', function () {
    $student = User::factory()->create();

    Livewire::withQueryParams(['area' => 'south-gate', 'budget' => '100000'])
        ->actingAs($student)
        ->test('pages::alerts')
        ->call('saveSearch')
        ->assertHasNoErrors();

    $search = $student->savedSearches()->sole();

    expect($search->area->value)->toBe('south-gate')
        ->and($search->max_rent)->toBe(100000)
        ->and($search->type)->toBeNull();
});

test('landlords cannot save vacancy alerts', function () {
    Livewire::actingAs(User::factory()->landlord()->create())->test('pages::alerts')
        ->call('saveSearch')
        ->assertForbidden();
});

test('only students with a matching search are alerted, once each', function () {
    $listing = Listing::factory()->create([
        'area' => 'south-gate', 'type' => 'self-con', 'annual_rent' => 90000,
    ]);
    Notification::fake();

    $matching = SavedSearch::factory()->create(['area' => 'south-gate', 'max_rent' => 90000])->user;
    SavedSearch::factory()->for($matching)->create();
    $tooExpensive = SavedSearch::factory()->create(['max_rent' => 80000])->user;
    $otherArea = SavedSearch::factory()->create(['area' => 'north-gate'])->user;
    $tooFar = SavedSearch::factory()->create(['max_distance_km' => 0])->user;

    SendVacancyAlerts::dispatchSync($listing);

    Notification::assertSentToTimes($matching, NewMatchingListing::class, 1);
    Notification::assertNotSentTo([$tooExpensive, $otherArea, $tooFar], NewMatchingListing::class);
});

test('nobody is alerted about a home that is no longer vacant', function () {
    Notification::fake();
    SavedSearch::factory()->create();

    SendVacancyAlerts::dispatchSync(Listing::factory()->rented()->create());

    Notification::assertNothingSent();
});

test('relisting a home alerts students at most once a day', function () {
    Queue::fake();
    $listing = Listing::factory()->rented()->create();
    $component = Livewire::actingAs($listing->landlord)->test('pages::landlord.listings');

    $component->call('relist', $listing->id)
        ->call('markRented', $listing->id)
        ->call('relist', $listing->id);

    Queue::assertPushed(SendVacancyAlerts::class, 1);

    $this->travel(2)->days();
    $component->call('markRented', $listing->id)->call('relist', $listing->id);

    Queue::assertPushed(SendVacancyAlerts::class, 2);
});

test('an alert appears in the app and opens the listing', function () {
    $listing = Listing::factory()->create();
    $student = SavedSearch::factory()->create()->user;

    SendVacancyAlerts::dispatchSync($listing);

    $notification = $student->notifications()->sole();

    Livewire::actingAs($student)->test('pages::alerts')
        ->assertSee($listing->title)
        ->call('open', $notification->id)
        ->assertRedirect(route('listings.show', $listing, absolute: false));

    expect($notification->fresh()->read_at)->not->toBeNull();
});
