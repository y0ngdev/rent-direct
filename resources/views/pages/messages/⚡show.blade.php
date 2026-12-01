<?php

use App\Actions\AcceptDeal;
use App\Actions\ProposeDeal;
use App\Enums\DealStatus;
use App\Models\Conversation;
use App\Models\Deal;
use App\Models\Message;
use App\Notifications\DealUpdated;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Conversation')] class extends Component {
    public Conversation $conversation;

    public string $body = '';

    public string $annual_rent = '';

    public string $move_in_date = '';

    public string $duration_months = '12';

    public string $terms = '';

    public function mount(Conversation $conversation): void
    {
        Gate::authorize('view', $conversation);

        $this->conversation = $conversation;
        $this->annual_rent = (string) $conversation->listing->annual_rent;
        $this->markAsRead();
    }

    public function markAsRead(): void
    {
        Gate::authorize('view', $this->conversation);

        $this->conversation->markReadBy(Auth::user());
    }

    /** @return Collection<int, Message> */
    #[Computed]
    public function thread(): Collection
    {
        return $this->conversation->messages()->with('sender')->latest('id')->limit(100)->get()->reverse()->values();
    }

    /** @return Collection<int, Deal> */
    #[Computed]
    public function deals(): Collection
    {
        return $this->conversation->deals()->with('proposer')->latest('id')->get();
    }

    public function send(): void
    {
        Gate::authorize('send', $this->conversation);

        $this->validate(['body' => ['required', 'string', 'max:2000']]);

        if (! RateLimiter::attempt('messages:'.Auth::id(), 20, fn () => true)) {
            throw ValidationException::withMessages([
                'body' => __('You are sending messages too quickly. Wait a minute and try again.'),
            ]);
        }

        $this->conversation->addMessage(Auth::user(), $this->body);
        $this->reset('body');
    }

    public function propose(ProposeDeal $proposeDeal): void
    {
        Gate::authorize('create', [Deal::class, $this->conversation]);

        $terms = $this->validate([
            'annual_rent' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'move_in_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'between:1,36'],
            'terms' => ['required', 'string', 'max:3000'],
        ]);

        $proposeDeal->handle($this->conversation, Auth::user(), $terms);

        $this->reset('move_in_date', 'terms');
    }

    public function accept(int $dealId, AcceptDeal $acceptDeal): void
    {
        $deal = $this->conversation->deals()->findOrFail($dealId);

        Gate::authorize('accept', $deal);

        $acceptDeal->handle($deal, Auth::user());

        $this->conversation->unsetRelation('listing');
    }

    public function decline(int $dealId): void
    {
        $this->close($dealId, 'decline', DealStatus::Declined, __(':name declined the proposal', ['name' => Auth::user()->name]));
    }

    public function withdraw(int $dealId): void
    {
        $this->close($dealId, 'withdraw', DealStatus::Withdrawn, __(':name withdrew their proposal', ['name' => Auth::user()->name]));
    }

    private function close(int $dealId, string $ability, DealStatus $status, string $headline): void
    {
        $deal = $this->conversation->deals()->findOrFail($dealId);

        Gate::authorize($ability, $deal);

        $closed = Deal::query()->whereKey($deal->id)->proposed()->update([
            'status' => $status,
            'responded_at' => now(),
        ]);

        if ($closed === 1) {
            $this->conversation->counterparty(Auth::user())->notify(new DealUpdated($deal->refresh(), $headline));
        }
    }
}; ?>

<div class="mx-auto grid w-full max-w-6xl gap-8 lg:grid-cols-[3fr_2fr]">
    <section class="flex min-w-0 flex-col gap-4" wire:poll.5s="markAsRead">
        <div>
            <flux:link :href="route('messages.index')" wire:navigate>← {{ __('All messages') }}</flux:link>
            <flux:heading size="xl" level="1" class="mt-2">{{ $conversation->counterparty(auth()->user())->name }}</flux:heading>
            <flux:text>
                <flux:link :href="route('listings.show', $conversation->listing)">{{ $conversation->listing->title }}</flux:link>
                · {{ $conversation->listing->formattedRent() }} {{ __('per year') }}
                · {{ $conversation->listing->status->label() }}
            </flux:text>
        </div>

        <ol
            class="flex max-h-[55svh] min-h-64 flex-col gap-3 overflow-y-auto bg-zinc-100 p-4 dark:bg-zinc-900"
            x-data
            x-init="$el.scrollTop = $el.scrollHeight; new MutationObserver(() => $el.scrollTop = $el.scrollHeight).observe($el, { childList: true })"
            aria-live="polite"
        >
            @foreach ($this->thread as $message)
                @php($isMine = $message->sender_id === auth()->id())
                <li wire:key="message-{{ $message->id }}" @class(['max-w-[85%] space-y-1', 'self-end text-end' => $isMine, 'self-start' => ! $isMine])>
                    <div @class([
                        'inline-block whitespace-pre-line break-words px-3 py-2 text-start text-sm',
                        'bg-accent text-accent-foreground' => $isMine,
                        'bg-white text-zinc-900 dark:bg-zinc-700 dark:text-white' => ! $isMine,
                    ])>{{ $message->body }}</div>
                    <flux:text size="sm">
                        <span class="sr-only">{{ $isMine ? __('You') : $message->sender->name }},</span>
                        <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->diffForHumans() }}</time>
                        @if ($isMine && $message->read_at)
                            · {{ __('Read') }}
                        @endif
                    </flux:text>
                </li>
            @endforeach
        </ol>

        @can('send', $conversation)
            <form wire:submit="send" class="space-y-3">
                <flux:textarea wire:model="body" :label="__('Message')" rows="2" required x-on:keydown.ctrl.enter="$wire.send()" />
                <flux:button type="submit" variant="primary">{{ __('Send') }}</flux:button>
            </form>
        @else
            <flux:callout icon="lock-closed">
                <flux:callout.text>{{ __('Messaging is paused until both accounts are verified.') }}</flux:callout.text>
            </flux:callout>
        @endcan
    </section>

    <section class="space-y-4" wire:poll.10s>
        <div>
            <flux:heading size="lg" level="2">{{ __('Deal') }}</flux:heading>
            <flux:text>{{ __('Put the terms in writing. A deal is agreed only when the other person accepts it.') }}</flux:text>
        </div>

        <flux:error name="deal" />

        @foreach ($this->deals as $deal)
            <flux:card wire:key="deal-{{ $deal->id }}" class="space-y-3">
                <x-deal-terms :deal="$deal" />

                <div class="flex flex-wrap gap-2">
                    @can('accept', $deal)
                        <flux:button size="sm" variant="primary" wire:click="accept({{ $deal->id }})" wire:confirm="{{ __('Agree to these terms? The home will be marked as rented.') }}">{{ __('Accept') }}</flux:button>
                    @endcan
                    @can('decline', $deal)
                        <flux:button size="sm" wire:click="decline({{ $deal->id }})">{{ __('Decline') }}</flux:button>
                    @endcan
                    @can('withdraw', $deal)
                        <flux:button size="sm" wire:click="withdraw({{ $deal->id }})">{{ __('Withdraw') }}</flux:button>
                    @endcan
                    @can('review', $deal)
                        <flux:button size="sm" :href="route('deals.index')" wire:navigate>{{ __('Rate the landlord') }}</flux:button>
                    @endcan
                </div>
            </flux:card>
        @endforeach

        @can('create', [App\Models\Deal::class, $conversation])
            <form wire:submit="propose" class="space-y-4">
                <flux:heading level="3">{{ __('Propose terms') }}</flux:heading>
                <flux:input wire:model="annual_rent" :label="__('Rent per year (₦)')" type="number" min="1000" required />
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:input wire:model="move_in_date" :label="__('Move-in date')" type="date" :min="today()->toDateString()" required />
                    <flux:input wire:model="duration_months" :label="__('Length in months')" type="number" min="1" max="36" required />
                </div>
                <flux:textarea wire:model="terms" :label="__('Terms')" rows="4" required :placeholder="__('What the rent covers, other charges, repairs, notice period…')" />
                <flux:button type="submit">{{ __('Send proposal') }}</flux:button>
            </form>
        @endcan
    </section>
</div>
