<?php

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Verification;
use App\Notifications\VerificationReviewed;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('a landlord submits identity and ownership documents for review', function () {
    Storage::fake('local');
    $landlord = User::factory()->landlord()->create();

    Livewire::actingAs($landlord)->test('pages::verification')
        ->set('nin', '12345678901')
        ->set('property_document', UploadedFile::fake()->create('property.pdf', 100, 'application/pdf'))
        ->set('ownership_proof', UploadedFile::fake()->image('ownership.jpg'))
        ->call('submit')
        ->assertHasNoErrors();

    $verification = $landlord->verification()->sole();

    expect($verification->status)->toBe(VerificationStatus::Pending)
        ->and($verification->nin)->toBe('12345678901')
        ->and(DB::table('verifications')->value('nin'))->not->toContain('12345678901');
    Storage::disk('local')->assertExists([$verification->property_document_path, $verification->ownership_proof_path]);
});

test('a landlord must send every required document', function () {
    $landlord = User::factory()->landlord()->create();

    Livewire::actingAs($landlord)->test('pages::verification')
        ->set('nin', '123')
        ->call('submit')
        ->assertHasErrors(['nin', 'property_document', 'ownership_proof']);

    $this->assertDatabaseEmpty('verifications');
});

test('an approved verification cannot be replaced', function () {
    Storage::fake('local');
    $student = User::factory()->verified()->create();

    Livewire::actingAs($student)->test('pages::verification')
        ->set('matric_number', 'CSC/22/9999')
        ->set('student_id', UploadedFile::fake()->image('id.jpg'))
        ->call('submit')
        ->assertForbidden();

    expect($student->verification()->sole()->status)->toBe(VerificationStatus::Approved);
});

test('a rejected applicant can send corrected documents', function () {
    Storage::fake('local');
    $student = User::factory()->create();
    Verification::factory()->rejected()->for($student)->create();

    Livewire::actingAs($student)->test('pages::verification')
        ->set('matric_number', 'CSC/22/9999')
        ->set('student_id', UploadedFile::fake()->image('id.jpg'))
        ->call('submit')
        ->assertHasNoErrors();

    $verification = $student->verification()->sole();

    expect($verification->status)->toBe(VerificationStatus::Pending)
        ->and($verification->rejection_reason)->toBeNull();
});

test('a matric number can only belong to one student', function () {
    Verification::factory()->create(['matric_number' => 'CVE/21/1234']);

    Livewire::actingAs(User::factory()->create())->test('pages::verification')
        ->set('matric_number', 'cve/21/1234')
        ->set('student_id', UploadedFile::fake()->image('id.jpg'))
        ->call('submit')
        ->assertHasErrors(['matric_number' => 'unique']);
});

test('an administrator approves a request and the applicant is told', function () {
    Notification::fake();
    $admin = User::factory()->admin()->create();
    $verification = Verification::factory()->create();

    Livewire::actingAs($admin)->test('pages::admin.verifications')
        ->call('approve', $verification->id);

    expect($verification->fresh()->status)->toBe(VerificationStatus::Approved)
        ->and($verification->fresh()->reviewed_by)->toBe($admin->id);
    Notification::assertSentTo($verification->user, VerificationReviewed::class);
});

test('rejecting a request requires a reason', function () {
    Notification::fake();
    $verification = Verification::factory()->create();

    Livewire::actingAs(User::factory()->admin()->create())->test('pages::admin.verifications')
        ->call('reject', $verification->id)
        ->assertHasErrors("reasons.{$verification->id}")
        ->set("reasons.{$verification->id}", 'The photo is blurred.')
        ->call('reject', $verification->id)
        ->assertHasNoErrors();

    expect($verification->fresh()->status)->toBe(VerificationStatus::Rejected)
        ->and($verification->fresh()->rejection_reason)->toBe('The photo is blurred.');
});

test('only administrators can open the review queue', function () {
    $this->actingAs(User::factory()->landlord()->create())
        ->get(route('admin.verifications'))
        ->assertForbidden();
});

test('identity documents open only for their owner and administrators', function (Closure $viewer, int $status) {
    Storage::fake('local');
    $verification = Verification::factory()->create(['student_id_path' => 'verifications/1/id.jpg']);
    Storage::disk('local')->put('verifications/1/id.jpg', 'document');

    $this->actingAs($viewer($verification))
        ->get(route('verification.document', [$verification, 'student-id']))
        ->assertStatus($status);
})->with([
    'owner' => [fn (Verification $verification) => $verification->user, 200],
    'administrator' => [fn () => User::factory()->admin()->create(), 200],
    'another user' => [fn () => User::factory()->create(), 403],
]);

test('deleting an account removes its identity documents', function () {
    Storage::fake('local');
    $verification = Verification::factory()->create();
    $path = "verifications/{$verification->user_id}/id.jpg";
    Storage::disk('local')->put($path, 'document');

    $verification->user->delete();

    Storage::disk('local')->assertMissing($path);
    $this->assertDatabaseEmpty('verifications');
});

test('a registered user can be made an administrator from the command line', function () {
    $user = User::factory()->create();

    $this->artisan('app:make-admin', ['email' => $user->email])->assertSuccessful();

    expect($user->fresh()->isAdmin())->toBeTrue();
});
