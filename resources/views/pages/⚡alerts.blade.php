<?php

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\SavedSearch;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Alerts')] class extends Component {
    public string $area = '';

    public string $type = '';

    public string $max_rent = '';

    public string $max_distance_km = '';

    /**
     * Prefill the form with the filters the student was browsing with.
     */
    public function mount(): void
    {
        $this->area = request()->string('area')->toString();
        $this->type = request()->string('type')->toString();
        $this->max_rent = request()->string('budget')->toString();
        $this->max_distance_km = request()->string('distance')->toString();
    }

    /** @return Collection<int, SavedSearch> */
    #[Computed]
    public function savedSearches(): Collection
    {
        return Auth::user()->savedSearches()->latest('id')->get();
    }

    #[Computed]
    public function notifications(): DatabaseNotificationCollection
    {
        return Auth::user()->notifications()->limit(30)->get();
    }

    public function saveSearch(): void
    {
        abort_unless(Auth::user()->isStudent(), 403);

        $validated = $this->validate([
            'area' => ['nullable', Rule::enum(ListingArea::class)],
            'type' => ['nullable', Rule::enum(ListingType::class)],
            'max_rent' => ['nullable', 'integer', 'min:1000', 'max:10000000'],
            'max_distance_km' => ['nullable', 'numeric', 'between:0.5,50'],
        ]);

        $limit = (int) config('rentdirect.max_saved_searches');

        if (Auth::user()->savedSearches()->count() >= $limit) {
            throw ValidationException::withMessages([
                'area' => __('You can keep up to :count alerts. Delete one first.', ['count' => $limit]),
            ]);
        }

        Auth::user()->savedSearches()->create(
            array_map(fn (mixed $value) => $value === '' ? null : $value, $validated),
        );

        $this->reset();
        unset($this->savedSearches);

        Flux::toast(variant: 'success', text: __('Alert saved.'));
    }

    public function deleteSearch(int $savedSearchId): void
    {
        Auth::user()->savedSearches()->whereKey($savedSearchId)->delete();

        unset($this->savedSearches);
    }

    public function open(string $notificationId): void
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();

        $this->redirect($notification->data['url']);
    }

    public function markAllAsRead(): void
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        unset($this->notifications);
    }
}; ?>

<div class="mx-auto w-full max-w-3xl space-y-10">
    <flux:heading size="xl" level="1">{{ __('Alerts') }}</flux:heading>

    @if (auth()->user()->isStudent())
        <section class="space-y-4">
            <div>
                <flux:heading size="lg" level="2">{{ __('Vacancy alerts') }}</flux:heading>
                <flux:text>{{ __('We tell you here and by email as soon as a matching room is listed. Leave a field blank to match anything.') }}</flux:text>
            </div>

            <form wire:submit="saveSearch" class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:select wire:model="area" :label="__('Area')">
                        <flux:select.option value="">{{ __('All areas') }}</flux:select.option>
                        @foreach (ListingArea::cases() as $option)
                            <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:select wire:model="type" :label="__('Home type')">
                        <flux:select.option value="">{{ __('Any type') }}</flux:select.option>
                        @foreach (ListingType::cases() as $option)
                            <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:input wire:model="max_rent" :label="__('Max rent per year (₦)')" type="number" min="1000" />
                    <flux:input wire:model="max_distance_km" :label="__('Max distance from campus (km)')" type="number" min="0.5" step="0.5" />
                </div>
                <flux:button type="submit" variant="primary">{{ __('Save alert') }}</flux:button>
            </form>

            <ul class="space-y-2">
                @foreach ($this->savedSearches as $savedSearch)
                    <li wire:key="search-{{ $savedSearch->id }}" class="flex items-center justify-between gap-3">
                        <flux:text>{{ $savedSearch->summary() }}</flux:text>
                        <flux:button size="sm" variant="ghost" wire:click="deleteSearch({{ $savedSearch->id }})">{{ __('Delete') }}</flux:button>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="space-y-4" wire:poll.15s>
        <div class="flex items-center justify-between gap-3">
            <flux:heading size="lg" level="2">{{ __('Notifications') }}</flux:heading>
            <flux:button size="sm" variant="ghost" wire:click="markAllAsRead">{{ __('Mark all as read') }}</flux:button>
        </div>

        <ul class="space-y-3">
            @forelse ($this->notifications as $notification)
                <li wire:key="notification-{{ $notification->id }}">
                    <button type="button" wire:click="open('{{ $notification->id }}')" class="block w-full cursor-pointer text-start">
                        <flux:card class="space-y-1">
                            <div class="flex items-center justify-between gap-3">
                                <flux:heading>{{ $notification->data['title'] }}</flux:heading>
                                @unless ($notification->read_at)
                                    <flux:badge color="red" size="sm">{{ __('New') }}</flux:badge>
                                @endunless
                            </div>
                            <flux:text>{{ $notification->data['body'] }}</flux:text>
                            <flux:text size="sm">{{ $notification->created_at->diffForHumans() }}</flux:text>
                        </flux:card>
                    </button>
                </li>
            @empty
                <li><flux:text>{{ __('Nothing yet.') }}</flux:text></li>
            @endforelse
        </ul>
    </section>
</div>
