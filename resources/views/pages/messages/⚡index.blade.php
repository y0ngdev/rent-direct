<?php

use App\Models\Conversation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Messages')] class extends Component {
    /** @return Collection<int, Conversation> */
    #[Computed]
    public function conversations(): Collection
    {
        $user = Auth::user();

        return Conversation::query()
            ->forUser($user)
            ->with(['listing.landlord', 'student', 'latestMessage'])
            ->withCount(['messages as unread_count' => function (Builder $messages) use ($user): void {
                $messages->whereNull('read_at')->where('sender_id', '!=', $user->id);
            }])
            ->orderByDesc('last_message_at')
            ->get();
    }
}; ?>

<div class="mx-auto w-full max-w-3xl space-y-6" wire:poll.15s>
    <flux:heading size="xl" level="1">{{ __('Messages') }}</flux:heading>

    <ul class="space-y-3">
        @forelse ($this->conversations as $conversation)
            <li wire:key="conversation-{{ $conversation->id }}">
                <a href="{{ route('messages.show', $conversation) }}" wire:navigate class="block">
                    <flux:card class="space-y-1">
                        <div class="flex items-center justify-between gap-3">
                            <flux:heading level="2">{{ $conversation->counterparty(auth()->user())->name }}</flux:heading>
                            @if ($conversation->unread_count > 0)
                                <flux:badge color="red" size="sm">{{ trans_choice(':count new|:count new', $conversation->unread_count) }}</flux:badge>
                            @endif
                        </div>
                        <flux:text size="sm">{{ $conversation->listing->title }} · {{ $conversation->listing->formattedRent() }}</flux:text>
                        <flux:text class="truncate">{{ $conversation->latestMessage?->body }}</flux:text>
                    </flux:card>
                </a>
            </li>
        @empty
            <li>
                <flux:text>
                    {{ auth()->user()->isStudent()
                        ? __('No conversations yet. Open a home and send the landlord a message.')
                        : __('No conversations yet. Students will message you about your listings.') }}
                </flux:text>
            </li>
        @endforelse
    </ul>
</div>
