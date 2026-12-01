<?php

namespace App\Policies;

use App\Enums\DealStatus;
use App\Enums\ListingStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\User;

class DealPolicy
{
    /**
     * Either participant may propose terms while the home is vacant and nothing else is waiting for a reply.
     */
    public function create(User $user, Conversation $conversation): bool
    {
        return $user->can('send', $conversation)
            && $conversation->listing->status === ListingStatus::Available
            && ! $conversation->deals()->proposed()->exists();
    }

    /**
     * Terms are agreed by the person who did not propose them.
     */
    public function accept(User $user, Deal $deal): bool
    {
        return $this->decline($user, $deal)
            && $user->can('send', $deal->conversation)
            && $deal->conversation->listing->status === ListingStatus::Available;
    }

    public function decline(User $user, Deal $deal): bool
    {
        return $deal->status === DealStatus::Proposed
            && $deal->proposed_by !== $user->id
            && $deal->conversation->hasParticipant($user);
    }

    public function withdraw(User $user, Deal $deal): bool
    {
        return $deal->status === DealStatus::Proposed && $deal->proposed_by === $user->id;
    }

    /**
     * Only the student on an agreed deal may rate the landlord, and only once.
     */
    public function review(User $user, Deal $deal): bool
    {
        return $deal->status === DealStatus::Accepted
            && $deal->conversation->student_id === $user->id
            && ! $deal->review()->exists();
    }
}
