<?php

namespace App\Jobs;

use App\Enums\UserRole;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\NewMatchingListing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class SendVacancyAlerts implements ShouldQueue
{
    use Queueable;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Listing $listing) {}

    /**
     * Notify each student whose saved search matches the vacancy, once each.
     */
    public function handle(): void
    {
        if (! $this->listing->isVisible()) {
            return;
        }

        User::query()
            ->where('role', UserRole::Student)
            ->whereNotNull('email_verified_at')
            ->whereHas('savedSearches', function (Builder $search): void {
                $search->matching($this->listing);
            })
            ->chunkById(100, function (Collection $students): void {
                Notification::send($students, new NewMatchingListing($this->listing));
            });
    }
}
