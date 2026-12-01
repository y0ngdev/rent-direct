<?php

use App\Models\Conversation;
use App\Models\Deal;
use App\Models\Review;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Deals')] class extends Component {
    use WithPagination;

    /** @var array<int, string> */
    public array $ratings = [];

    /** @var array<int, string> */
    public array $comments = [];

    /** @return LengthAwarePaginator<int, Deal> */
    #[Computed]
    public function deals(): LengthAwarePaginator
    {
        return $this->ownDeals()
            ->with(['conversation.listing.landlord', 'conversation.student', 'proposer', 'review'])
            ->latest('id')
            ->paginate(10);
    }

    public function submitReview(int $dealId): void
    {
        $deal = $this->ownDeals()->findOrFail($dealId);

        Gate::authorize('review', $deal);

        $this->validate([
            "ratings.{$dealId}" => ['required', 'integer', 'between:1,5'],
            "comments.{$dealId}" => ['nullable', 'string', 'max:1000'],
        ], [
            "ratings.{$dealId}.required" => __('Choose a rating.'),
        ]);

        $review = new Review([
            'rating' => (int) $this->ratings[$dealId],
            'comment' => $this->comments[$dealId] ?? null,
        ]);
        $review->student()->associate(Auth::user());
        $review->landlord()->associate($deal->conversation->listing->landlord_id);
        $deal->review()->save($review);

        unset($this->deals, $this->ratings[$dealId], $this->comments[$dealId]);

        Flux::toast(variant: 'success', text: __('Thank you. Your review is published.'));
    }

    /** @return Builder<Deal> */
    private function ownDeals(): Builder
    {
        return Deal::query()->whereIn('conversation_id', Conversation::query()->forUser(Auth::user())->select('id'));
    }
}; ?>

<div class="mx-auto w-full max-w-3xl space-y-6">
    <div>
        <flux:heading size="xl" level="1">{{ __('Deals') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Both sides see the same terms and the same history.') }}</flux:text>
    </div>

    @forelse ($this->deals as $deal)
        <flux:card wire:key="deal-{{ $deal->id }}" class="space-y-4">
            <div>
                <flux:heading size="lg" level="2">{{ $deal->conversation->listing->title }}</flux:heading>
                <flux:text size="sm">
                    {{ __('Landlord: :landlord · Student: :student', ['landlord' => $deal->conversation->listing->landlord->name, 'student' => $deal->conversation->student->name]) }}
                </flux:text>
            </div>

            <x-deal-terms :deal="$deal" />

            <flux:link :href="route('messages.show', $deal->conversation_id)" wire:navigate>{{ __('Open conversation') }}</flux:link>

            @if ($deal->review)
                <flux:text>
                    {{ __('Review: :rating out of 5', ['rating' => $deal->review->rating]) }}
                    @if ($deal->review->comment)
                        — {{ $deal->review->comment }}
                    @endif
                </flux:text>
            @elseif (auth()->user()->can('review', $deal))
                <form wire:submit="submitReview({{ $deal->id }})" class="space-y-3">
                    <flux:select wire:model="ratings.{{ $deal->id }}" :label="__('Rate your landlord')">
                        <flux:select.option value="">{{ __('Choose a rating') }}</flux:select.option>
                        @foreach ([5 => __('Excellent'), 4 => __('Good'), 3 => __('Fair'), 2 => __('Poor'), 1 => __('Very poor')] as $value => $label)
                            <flux:select.option :value="$value">{{ $value }} — {{ $label }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:textarea wire:model="comments.{{ $deal->id }}" :label="__('Comment (optional)')" rows="3" />
                    <flux:button type="submit" variant="primary">{{ __('Publish review') }}</flux:button>
                </form>
            @endif
        </flux:card>
    @empty
        <flux:text>{{ __('No deals yet. Propose terms from a conversation.') }}</flux:text>
    @endforelse

    <flux:pagination :paginator="$this->deals" />
</div>
