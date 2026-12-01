<?php

namespace App\Actions;

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Verification;
use App\Notifications\VerificationReviewed;

class ReviewVerification
{
    /**
     * Record an administrator's decision and tell the applicant.
     */
    public function handle(Verification $verification, User $reviewer, VerificationStatus $decision, ?string $reason = null): void
    {
        $verification->forceFill([
            'status' => $decision,
            'rejection_reason' => $decision === VerificationStatus::Rejected ? $reason : null,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();

        $verification->user->notify(new VerificationReviewed($verification));
    }
}
