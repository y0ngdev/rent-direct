<?php

namespace App\Policies;

use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\Verification;

class VerificationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Identity documents are private to their owner and administrators.
     */
    public function view(User $user, Verification $verification): bool
    {
        return $user->isAdmin() || $user->id === $verification->user_id;
    }

    public function review(User $user, Verification $verification): bool
    {
        return $user->isAdmin()
            && $user->id !== $verification->user_id
            && $verification->status === VerificationStatus::Pending;
    }
}
