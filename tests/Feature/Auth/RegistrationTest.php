<?php

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new landlords can register without documents', function () {
    $response = $this->post(route('register.store'), [
        'role' => 'landlord',
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();

    $user = User::sole();

    expect($user->role)->toBe(UserRole::Landlord)
        ->and($user->verification)->toBeNull();
});

test('new students register with a matric number and student ID awaiting review', function () {
    Storage::fake('local');

    $response = $this->post(route('register.store'), [
        'role' => 'student',
        'name' => 'Jane Doe',
        'email' => 'student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'matric_number' => ' cve/21/1234 ',
        'student_id' => UploadedFile::fake()->image('student-id.jpg'),
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $verification = User::sole()->verification;

    expect($verification->matric_number)->toBe('CVE/21/1234')
        ->and($verification->status)->toBe(VerificationStatus::Pending);
    Storage::disk('local')->assertExists($verification->student_id_path);
});

test('students cannot register without valid proof of enrolment', function (array $overrides, string $field) {
    Storage::fake('local');

    $response = $this->post(route('register.store'), [
        'role' => 'student',
        'name' => 'Jane Doe',
        'email' => 'student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'matric_number' => 'CVE/21/1234',
        'student_id' => UploadedFile::fake()->image('student-id.jpg'),
        ...$overrides,
    ]);

    $response->assertSessionHasErrors($field);

    $this->assertGuest();
    $this->assertDatabaseEmpty('users');
})->with([
    'missing matric number' => [['matric_number' => ''], 'matric_number'],
    'malformed matric number' => [['matric_number' => '12345'], 'matric_number'],
    'missing student ID' => [['student_id' => null], 'student_id'],
    'executable instead of an ID' => [fn () => ['student_id' => UploadedFile::fake()->create('id.php', 10, 'application/x-php')], 'student_id'],
]);

test('nobody can register as an administrator', function () {
    $response = $this->post(route('register.store'), [
        'role' => 'admin',
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('role');

    $this->assertDatabaseEmpty('users');
});
