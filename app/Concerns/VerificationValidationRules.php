<?php

namespace App\Concerns;

use App\Enums\VerificationStatus;
use App\Models\Verification;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

trait VerificationValidationRules
{
    /**
     * Get the rules for a student's proof of enrolment.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|object|string>>
     */
    protected function studentVerificationRules(?int $userId = null): array
    {
        return [
            'matric_number' => [
                'required',
                'string',
                'regex:/^[A-Z]{3}\/\d{2}\/\d{4}$/',
                Rule::unique(Verification::class)->where(function ($query) use ($userId): void {
                    $query->where('status', '!=', VerificationStatus::Rejected->value);

                    if ($userId !== null) {
                        $query->where('user_id', '!=', $userId);
                    }
                }),
            ],
            'student_id' => $this->documentRules(),
        ];
    }

    /**
     * Get the rules for a landlord's proof of identity and ownership.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|object|string>>
     */
    protected function landlordVerificationRules(): array
    {
        return [
            'nin' => ['required', 'digits:11'],
            'property_document' => $this->documentRules(),
            'ownership_proof' => $this->documentRules(),
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function documentRules(): array
    {
        return ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
    }

    /**
     * Get the messages that explain the formats we expect.
     *
     * @return array<string, string>
     */
    protected function verificationMessages(): array
    {
        return [
            'matric_number.regex' => __('Enter your matric number like CVE/21/1234.'),
            'matric_number.unique' => __('This matric number is already registered.'),
            'nin.digits' => __('Your NIN has 11 digits.'),
        ];
    }

    protected function normalizeMatricNumber(string $matricNumber): string
    {
        return Str::upper(trim($matricNumber));
    }
}
