<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * Vacant listings from verified landlords are public. Anything else stays
     * visible to its owner, administrators and students already talking about it.
     */
    public function view(?User $user, Listing $listing): bool
    {
        if ($listing->isVisible()) {
            return true;
        }

        return $user !== null && (
            $user->id === $listing->landlord_id
            || $user->isAdmin()
            || $listing->conversations()->where('student_id', $user->id)->exists()
        );
    }

    /**
     * Only landlords with approved NIN, property and ownership documents may list.
     */
    public function create(User $user): bool
    {
        return $user->isLandlord() && $user->isVerified();
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->landlord_id && $this->create($user);
    }

    /**
     * Listings with an agreed deal are kept, so a landlord cannot erase the reviews tied to them.
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->landlord_id && ! $listing->hasAgreedDeal();
    }
}
