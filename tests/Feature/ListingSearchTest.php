<?php

use App\Models\Listing;
use App\Models\User;
use App\Models\Verification;
use Livewire\Livewire;

test('guests see only vacant homes from verified landlords', function () {
    $vacant = Listing::factory()->create(['title' => 'Vacant verified room']);
    Listing::factory()->rented()->create(['title' => 'Rented room']);
    $unverified = User::factory()->landlord()->has(Verification::factory()->landlord())->create();
    Listing::factory()->for($unverified, 'landlord')->create(['title' => 'Unverified room']);

    $this->get(route('listings.index'))
        ->assertOk()
        ->assertSee($vacant->title)
        ->assertDontSee('Rented room')
        ->assertDontSee('Unverified room');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($vacant->title)
        ->assertDontSee('Rented room')
        ->assertDontSee('Unverified room');
});

test('students filter homes by area, type, budget and distance', function (string $filter, string $value) {
    $match = Listing::factory()->create([
        'area' => 'south-gate', 'type' => 'self-con', 'annual_rent' => 80000,
        'latitude' => 7.3045, 'longitude' => 5.1372,
    ]);
    $other = Listing::factory()->create([
        'area' => 'road-block', 'type' => 'one-bedroom', 'annual_rent' => 250000,
        'latitude' => 7.3500, 'longitude' => 5.2000,
    ]);

    Livewire::test('pages::listings.index')
        ->set($filter, $value)
        ->assertSeeHtml(route('listings.show', $match))
        ->assertDontSeeHtml(route('listings.show', $other))
        ->assertDispatched('listings-filtered', fn (string $event, array $params) => count($params['markers']) === 1);
})->with([
    'area' => ['area', 'south-gate'],
    'type' => ['type', 'self-con'],
    'budget' => ['budget', '100000'],
    'distance' => ['distance', '2'],
]);

test('the landing page search carries its filters to the results', function () {
    $match = Listing::factory()->create(['area' => 'north-gate']);
    $other = Listing::factory()->create(['area' => 'road-block']);

    Livewire::withQueryParams(['area' => 'north-gate', 'type' => '', 'budget' => ''])
        ->test('pages::listings.index')
        ->assertSeeHtml(route('listings.show', $match))
        ->assertDontSeeHtml(route('listings.show', $other));
});

test('homes are shown twelve to a page', function () {
    $oldest = Listing::factory()->create();
    Listing::factory()->count(12)->create();
    $oldestLink = 'href="'.route('listings.show', $oldest).'"';

    Livewire::test('pages::listings.index')
        ->assertSee('13 homes found')
        ->assertDontSeeHtml($oldestLink)
        ->call('nextPage')
        ->assertSeeHtml($oldestLink);
});

test('changing a filter returns to the first page', function () {
    Listing::factory()->count(13)->create(['area' => 'south-gate']);

    Livewire::test('pages::listings.index')
        ->call('gotoPage', 2)
        ->set('area', 'south-gate')
        ->assertSet('paginators.page', 1);
});

test('listing text is escaped on the listing page', function () {
    $listing = Listing::factory()->create(['title' => '<script>alert(1)</script>']);

    $this->get(route('listings.show', $listing))
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', escape: false);
});
