<?php

namespace App\Actions;

use App\Enums\DealStatus;
use App\Enums\ListingStatus;
use App\Models\Deal;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\DealUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcceptDeal
{
    /**
     * Agree a proposed deal and take the home off the market. The listing row is
     * locked so that two students can never both agree a deal for the same home.
     */
    public function handle(Deal $deal, User $acceptor): void
    {
        DB::transaction(function () use ($deal): void {
            $listing = Listing::query()->lockForUpdate()->findOrFail($deal->conversation->listing_id);

            $accepted = $listing->status === ListingStatus::Available
                && Deal::query()->whereKey($deal->id)->proposed()->update([
                    'status' => DealStatus::Accepted,
                    'responded_at' => now(),
                ]) === 1;

            if (! $accepted) {
                throw ValidationException::withMessages([
                    'deal' => __('This proposal is no longer open.'),
                ]);
            }

            $listing->markRented();
        });

        $deal->refresh();

        $deal->conversation->counterparty($acceptor)->notify(
            new DealUpdated($deal, __(':name agreed to the deal', ['name' => $acceptor->name])),
        );
    }
}
