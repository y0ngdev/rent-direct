<?php

namespace App\Actions;

use App\Models\Conversation;
use App\Models\Deal;
use App\Models\User;
use App\Notifications\DealUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProposeDeal
{
    /**
     * Put terms in front of the other participant.
     *
     * @param  array{annual_rent: int|string, move_in_date: string, duration_months: int|string, terms: string}  $terms
     */
    public function handle(Conversation $conversation, User $proposer, array $terms): Deal
    {
        $deal = DB::transaction(function () use ($conversation, $proposer, $terms): Deal {
            Conversation::query()->lockForUpdate()->findOrFail($conversation->id);

            if ($conversation->deals()->proposed()->exists()) {
                throw ValidationException::withMessages([
                    'terms' => __('There is already a proposal waiting for a reply.'),
                ]);
            }

            $deal = new Deal($terms);
            $deal->proposer()->associate($proposer);
            $conversation->deals()->save($deal);

            return $deal;
        });

        $conversation->counterparty($proposer)->notify(
            new DealUpdated($deal, __(':name proposed a deal', ['name' => $proposer->name])),
        );

        return $deal;
    }
}
