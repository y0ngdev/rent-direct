<?php

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    #[Computed]
    public function unreadMessages(): int
    {
        return Message::query()->unreadBy(Auth::user())->count();
    }

    #[Computed]
    public function unreadAlerts(): int
    {
        return Auth::user()->unreadNotifications()->count();
    }
}; ?>

<div class="grid gap-px" wire:poll.20s>
    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('messages.index')" :badge="$this->unreadMessages ?: null" wire:navigate wire:current="bg-zinc-200 dark:bg-zinc-800">
        {{ __('Messages') }}
    </flux:sidebar.item>

    <flux:sidebar.item icon="bell" :href="route('alerts.index')" :badge="$this->unreadAlerts ?: null" wire:navigate wire:current="bg-zinc-200 dark:bg-zinc-800">
        {{ __('Alerts') }}
    </flux:sidebar.item>
</div>
