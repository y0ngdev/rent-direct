<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Verification>
 */
class VerificationFactory extends Factory
{
    /**
     * Define a student's pending verification.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => VerificationStatus::Pending,
            'matric_number' => 'CVE/'.fake()->numberBetween(18, 25).'/'.fake()->unique()->numerify('####'),
            'student_id_path' => 'verifications/example/student-id.jpg',
        ];
    }

    public function landlord(): static
    {
        return $this->state(fn (array $attributes) => [
            'matric_number' => null,
            'student_id_path' => null,
            'nin' => fake()->numerify('###########'),
            'property_document_path' => 'verifications/example/property.pdf',
            'ownership_proof_path' => 'verifications/example/ownership.pdf',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VerificationStatus::Approved,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => VerificationStatus::Rejected,
            'rejection_reason' => 'The document is unreadable.',
            'reviewed_at' => now(),
        ]);
    }
}
