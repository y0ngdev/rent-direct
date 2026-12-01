<?php

use App\Enums\ListingStatus;
use App\Models\Listing;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My listings')] class extends Component {
    public function mount(): void
    {
        abort_unless(Auth::user()->isLandlord(), 403);
    }

    /** @return Collection<int, Listing> */
    #[Computed]
    public function listings(): Collection
    {
        return Auth::user()->listings()->with('photos')->withCount('conversations')->latest()->get();
    }

    public function markRented(int $listingId): void
    {
        $listing = $this->ownListing($listingId);

        Gate::authorize('update', $listing);

        DB::transaction(fn () => $listing->markRented());

        Flux::toast(variant: 'success', text: __('Listing marked as rented.'));
    }

    public function relist(int $listingId): void
    {
        $listing = $this->ownListing($listingId);

        Gate::authorize('update', $listing);

        if ($listing->status !== ListingStatus::Rented) {
            return;
        }

        $listing->forceFill(['status' => ListingStatus::Available])->save();
        $listing->announceVacancy();

        Flux::toast(variant: 'success', text: __('Listing is vacant again.'));
    }

    public function delete(int $listingId): void
    {
        $listing = $this->ownListing($listingId);

        Gate::authorize('delete', $listing);

        $listing->delete();

        unset($this->listings);

        Flux::toast(variant: 'success', text: __('Listing deleted.'));
    }

    private function ownListing(int $listingId): Listing
    {
        return Auth::user()->listings()->findOrFail($listingId);
    }
}; ?>

<div class="mx-auto w-full max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">{{ __('My listings') }}</flux:heading>

        @can('create', App\Models\Listing::class)
            <flux:button variant="primary" icon="plus" :href="route('landlord.listings.create')" wire:navigate>{{ __('List a home') }}</flux:button>
        @endcan
    </div>

    @cannot('create', App\Models\Listing::class)
        <flux:callout icon="shield-check" color="amber">
            <flux:callout.heading>{{ __('Verification needed before listing') }}</flux:callout.heading>
            <flux:callout.text>
                {{ __('Submit your NIN, property document and proof of ownership.') }}
                <flux:callout.link :href="route('verification.edit')" wire:navigate>{{ __('Go to verification') }}</flux:callout.link>
            </flux:callout.text>
        </flux:callout>
    @endcannot

    @forelse ($this->listings as $listing)
        <flux:card wire:key="listing-{{ $listing->id }}" class="flex flex-wrap items-center gap-4">
            @if ($listing->photos->isNotEmpty())
                <img src="{{ $listing->photos->first()->url() }}" alt="" class="size-20 object-cover">
            @endif

            <div class="min-w-48 flex-1 space-y-1">
                <flux:heading level="2">
                    <flux:link :href="route('listings.show', $listing)">{{ $listing->title }}</flux:link>
                </flux:heading>
                <flux:text>{{ $listing->formattedRent() }} {{ __('per year') }} · {{ $listing->area->label() }}</flux:text>
                <div class="flex items-center gap-2">
                    <flux:badge size="sm" :color="$listing->status->color()">{{ $listing->status->label() }}</flux:badge>
                    <flux:text size="sm">{{ trans_choice(':count conversation|:count conversations', $listing->conversations_count) }}</flux:text>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('update', $listing)
                    <flux:button size="sm" :href="route('landlord.listings.edit', $listing)" wire:navigate>{{ __('Edit') }}</flux:button>

                    @if ($listing->status === ListingStatus::Available)
                        <flux:button size="sm" wire:click="markRented({{ $listing->id }})" wire:confirm="{{ __('Mark this home as rented? Open proposals will be declined.') }}">{{ __('Mark rented') }}</flux:button>
                    @else
                        <flux:button size="sm" wire:click="relist({{ $listing->id }})">{{ __('Mark vacant') }}</flux:button>
                    @endif
                @endcan

                @can('delete', $listing)
                    <flux:button size="sm" variant="danger" wire:click="delete({{ $listing->id }})" wire:confirm="{{ __('Delete this listing and its conversations? This cannot be undone.') }}">{{ __('Delete') }}</flux:button>
                @endcan
            </div>
        </flux:card>
    @empty
        <flux:text>{{ __('You have not listed a home yet.') }}</flux:text>
    @endforelse
</div>
