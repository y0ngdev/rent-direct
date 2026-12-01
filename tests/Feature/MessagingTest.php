<?php

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

test('a verified student messages a landlord directly', function () {
    $listing = Listing::factory()->create();
    $student = User::factory()->verified()->create();

    Livewire::actingAs($student)->test('pages::listings.show', ['listing' => $listing])
        ->set('message', 'Is the room still available?')
        ->call('contact')
        ->assertHasNoErrors()
        ->assertRedirect(route('messages.show', Conversation::sole()));

    expect(Message::sole()->body)->toBe('Is the room still available?')
        ->and(DB::table('messages')->value('body'))->not->toContain('still available');
});

test('an unverified student cannot contact a landlord', function () {
    $listing = Listing::factory()->create();

    Livewire::actingAs(User::factory()->create())->test('pages::listings.show', ['listing' => $listing])
        ->set('message', 'Hello')
        ->call('contact')
        ->assertForbidden();

    $this->assertDatabaseEmpty('conversations');
});

test('the landlord reads and replies to the student', function () {
    $message = Message::factory()->create();
    $conversation = $message->conversation;

    Livewire::actingAs($conversation->listing->landlord)
        ->test('pages::messages.show', ['conversation' => $conversation])
        ->assertSee($message->body)
        ->set('body', 'Yes, come on Saturday.')
        ->call('send')
        ->assertHasNoErrors()
        ->assertSet('body', '');

    expect($message->fresh()->read_at)->not->toBeNull()
        ->and($conversation->messages()->count())->toBe(2);
});

test('outsiders cannot read a conversation', function (Closure $outsider) {
    $conversation = Conversation::factory()->create();

    $this->actingAs($outsider())
        ->get(route('messages.show', $conversation))
        ->assertForbidden();
})->with([
    'another student' => [fn () => User::factory()->verified()->create()],
    'another landlord' => [fn () => User::factory()->landlord()->verified()->create()],
    'administrator' => [fn () => User::factory()->admin()->create()],
]);

test('the inbox lists only the user\'s own conversations', function () {
    $mine = Message::factory()->create(['body' => 'My question']);
    Message::factory()->create(['body' => 'Someone else\'s question']);

    Livewire::actingAs($mine->conversation->student)->test('pages::messages.index')
        ->assertSee('My question')
        ->assertDontSee('Someone else\'s question');
});

test('messaging pauses when an account loses verification', function () {
    $conversation = Conversation::factory()->create();
    $conversation->student->verification()->delete();

    Livewire::actingAs($conversation->listing->landlord)
        ->test('pages::messages.show', ['conversation' => $conversation])
        ->set('body', 'Hello')
        ->call('send')
        ->assertForbidden();

    $this->assertDatabaseEmpty('messages');
});

test('message sending is rate limited', function () {
    $conversation = Conversation::factory()->create();
    $component = Livewire::actingAs($conversation->student)
        ->test('pages::messages.show', ['conversation' => $conversation]);

    foreach (range(1, 20) as $number) {
        $component->set('body', "Message {$number}")->call('send')->assertHasNoErrors();
    }

    $component->set('body', 'One too many')->call('send')->assertHasErrors('body');

    expect($conversation->messages()->count())->toBe(20);
});
