<?php

namespace App\Actions\Fortify;

use App\Actions\SubmitVerification;
use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Concerns\VerificationValidationRules;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules, VerificationValidationRules;

    public function __construct(private SubmitVerification $submitVerification) {}

    /**
     * Validate and create a newly registered user. Students prove their
     * enrolment now; landlords submit documents before they can list.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        if (is_string($input['matric_number'] ?? null)) {
            $input['matric_number'] = $this->normalizeMatricNumber($input['matric_number']);
        }

        $isStudent = ($input['role'] ?? null) === UserRole::Student->value;

        $validated = Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'role' => ['required', Rule::enum(UserRole::class)->except(UserRole::Admin)],
            ...($isStudent ? $this->studentVerificationRules() : []),
        ], $this->verificationMessages())->validate();

        return DB::transaction(function () use ($input, $validated, $isStudent): User {
            $user = new User([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);
            $user->forceFill(['role' => $validated['role']])->save();

            if ($isStudent) {
                $this->submitVerification->handle($user, $validated);
            }

            return $user;
        });
    }
}
