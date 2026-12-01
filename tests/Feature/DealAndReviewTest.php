<?php

use App\Enums\DealStatus;
use App\Enums\ListingStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\Review;
use App\Models\User;
use App\Notifications\DealUpdated;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('a participant proposes terms and the other side is told', function () {
    Notification::fake();
    $conversation = Conversation::factory()->create();

    Livewire::actingAs($conversation->listing->landlord)
        ->test('pages::messages.show', ['conversation' => $conversation])
        ->set('annual_rent', '90000')
        ->set('move_in_date', now()->addWeek()->toDateString())
        ->set('terms', 'Rent covers water.')
        ->call('propose')
        ->assertHasNoErrors();

    expect(Deal::sole()->status)->toBe(DealStatus::Proposed)
        ->and(Deal::sole()->annual_rent)->toBe(90000);
    Notification::assertSentTo($conversation->student, DealUpdated::class);
});

test('only one proposal can wait for a reply', function () {
    $deal = Deal::factory()->create();

    Livewire::actingAs($deal->conversation->student)
        ->test('pages::messages.show', ['conversation' => $deal->conversation])
        ->set('move_in_date', now()->addWeek()->toDateString())
        ->set('terms', 'Another offer')
        ->call('propose')
        ->assertForbidden();

    $this->assertDatabaseCount('deals', 1);
});

test('accepting closes the deal, rents the home and declines rival proposals', function () {
    Notification::fake();
    $deal = Deal::factory()->create();
    $listing = $deal->conversation->listing;
    $rival = Deal::factory()->for(Conversation::factory()->for($listing))->create();

    Livewire::actingAs($listing->landlord)
        ->test('pages::messages.show', ['conversation' => $deal->conversation])
        ->call('accept', $deal->id)
        ->assertHasNoErrors();

    expect($deal->fresh()->status)->toBe(DealStatus::Accepted)
        ->and($rival->fresh()->status)->toBe(DealStatus::Declined)
        ->and($listing->fresh()->status)->toBe(ListingStatus::Rented);
    Notification::assertSentTo($deal->conversation->student, DealUpdated::class);
});

test('nobody can accept their own proposal', function () {
    $deal = Deal::factory()->create();

    Livewire::actingAs($deal->conversation->student)
        ->test('pages::messages.show', ['conversation' => $deal->conversation])
        ->call('accept', $deal->id)
        ->assertForbidden();

    expect($deal->fresh()->status)->toBe(DealStatus::Proposed);
});

test('a deal cannot be reached through another conversation', function () {
    $deal = Deal::factory()->create();
    $other = Conversation::factory()->create();

    Livewire::actingAs($other->student)
        ->test('pages::messages.show', ['conversation' => $other])
        ->call('decline', $deal->id)
        ->assertNotFound();

    expect($deal->fresh()->status)->toBe(DealStatus::Proposed);
});

test('a proposal can be declined by the recipient or withdrawn by its author', function (string $action, string $actor, DealStatus $expected) {
    Notification::fake();
    $deal = Deal::factory()->create();
    $user = $actor === 'author' ? $deal->conversation->student : $deal->conversation->listing->landlord;

    Livewire::actingAs($user)
        ->test('pages::messages.show', ['conversation' => $deal->conversation])
        ->call($action, $deal->id);

    expect($deal->fresh()->status)->toBe($expected)
        ->and($deal->conversation->listing->fresh()->status)->toBe(ListingStatus::Available);
})->with([
    'declined' => ['decline', 'recipient', DealStatus::Declined],
    'withdrawn' => ['withdraw', 'author', DealStatus::Withdrawn],
]);

test('the student on an agreed deal rates the landlord once', function () {
    $deal = Deal::factory()->accepted()->create();
    $component = Livewire::actingAs($deal->conversation->student)->test('pages::deals');

    $component->set("ratings.{$deal->id}", '4')
        ->set("comments.{$deal->id}", 'Honest and quick to reply.')
        ->call('submitReview', $deal->id)
        ->assertHasNoErrors();

    $component->set("ratings.{$deal->id}", '1')
        ->call('submitReview', $deal->id)
        ->assertForbidden();

    expect(Review::sole()->rating)->toBe(4)
        ->and(Review::sole()->landlord_id)->toBe($deal->conversation->listing->landlord_id);
});

test('reviews are refused without an agreed deal of your own', function (Closure $scenario) {
    [$deal, $user] = $scenario();

    Livewire::actingAs($user)->test('pages::deals')
        ->set("ratings.{$deal->id}", '5')
        ->call('submitReview', $deal->id)
        ->assertForbidden();

    $this->assertDatabaseEmpty('reviews');
})->with([
    'deal not yet agreed' => [function () {
        $deal = Deal::factory()->create();

        return [$deal, $deal->conversation->student];
    }],
    'landlord rating themselves' => [function () {
        $deal = Deal::factory()->accepted()->create();

        return [$deal, $deal->conversation->listing->landlord];
    }],
]);

test('a stranger cannot find another student\'s deal to review', function () {
    $deal = Deal::factory()->accepted()->create();

    Livewire::actingAs(User::factory()->verified()->create())->test('pages::deals')
        ->set("ratings.{$deal->id}", '1')
        ->call('submitReview', $deal->id)
        ->assertNotFound();
});

test('a rating must be between one and five', function () {
    $deal = Deal::factory()->accepted()->create();

    Livewire::actingAs($deal->conversation->student)->test('pages::deals')
        ->set("ratings.{$deal->id}", '6')
        ->call('submitReview', $deal->id)
        ->assertHasErrors("ratings.{$deal->id}");
});
