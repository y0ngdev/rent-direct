<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->hasParticipant($user);
    }

    /**
     * Only verified students may start a conversation, and only about a vacant home.
     */
    public function create(User $user, Listing $listing): bool
    {
        return $user->isStudent() && $user->isVerified() && $listing->isVisible();
    }

    /**
     * Both participants must still be verified for a conversation to continue.
     */
    public function send(User $user, Conversation $conversation): bool
    {
        return $conversation->hasParticipant($user)
            && $conversation->student->isVerified()
            && $conversation->listing->landlord->isVerified();
    }
}
