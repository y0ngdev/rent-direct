<?php

namespace App\Actions;

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SubmitVerification
{
    /**
     * Store a user's identity documents privately and queue them for review.
     * The data must already be validated for the user's role.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(User $user, array $data): Verification
    {
        $existing = $user->verification;

        abort_if($existing !== null && $existing->status !== VerificationStatus::Rejected, 403);

        $replacedPaths = $existing === null ? [] : array_filter(array_map(
            fn (string $column): ?string => $existing->getAttribute($column),
            array_values(Verification::DOCUMENTS),
        ));

        $store = fn (UploadedFile $file): string => (string) $file->store("verifications/{$user->id}", 'local');

        $attributes = $user->isLandlord()
            ? [
                'nin' => $data['nin'],
                'property_document_path' => $store($data['property_document']),
                'ownership_proof_path' => $store($data['ownership_proof']),
            ]
            : [
                'matric_number' => $data['matric_number'],
                'student_id_path' => $store($data['student_id']),
            ];

        $verification = $existing ?? $user->verification()->make();

        $verification->fill($attributes)->forceFill([
            'status' => VerificationStatus::Pending,
            'rejection_reason' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ])->save();

        Storage::disk('local')->delete($replacedPaths);

        $user->setRelation('verification', $verification);

        return $verification;
    }
}
