<?php

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\Listing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts::public')] #[Title('Find a home near FUTA')] class extends Component {
    use WithPagination;

    private const FILTERS = ['area', 'type', 'budget', 'distance', 'sort'];

    #[Url(except: '')]
    public string $area = '';

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $budget = '';

    #[Url(except: '')]
    public string $distance = '';

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    public function updated(string $property): void
    {
        if (in_array($property, self::FILTERS, true)) {
            $this->refreshResults();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(self::FILTERS);
        $this->refreshResults();
    }

    /** @return LengthAwarePaginator<int, Listing> */
    #[Computed]
    public function listings(): LengthAwarePaginator
    {
        [$column, $direction] = match ($this->sort) {
            'cheapest' => ['annual_rent', 'asc'],
            'closest' => ['distance_km', 'asc'],
            default => ['created_at', 'desc'],
        };

        return $this->filteredListings()
            ->with([
                'photos',
                'landlord' => fn ($landlord) => $landlord
                    ->withAvg('receivedReviews', 'rating')
                    ->withCount('receivedReviews'),
            ])
            ->orderBy($column, $direction)
            ->orderByDesc('id')
            ->paginate(12);
    }

    /** @return array<int, array{title: string, rent: string, url: string, latitude: float, longitude: float}> */
    #[Computed]
    public function markers(): array
    {
        return $this->filteredListings()
            ->latest()
            ->limit(200)
            ->get()
            ->map(fn (Listing $listing): array => [
                'title' => $listing->title,
                'rent' => $listing->formattedRent().' a year',
                'url' => route('listings.show', $listing),
                'latitude' => $listing->latitude,
                'longitude' => $listing->longitude,
            ])
            ->all();
    }

    private function refreshResults(): void
    {
        $this->resetPage();
        $this->dispatch('listings-filtered', markers: $this->markers);
    }

    /** @return Builder<Listing> */
    private function filteredListings(): Builder
    {
        return Listing::query()
            ->visible()
            ->when(ListingArea::tryFrom($this->area), fn (Builder $query, ListingArea $area) => $query->where('area', $area))
            ->when(ListingType::tryFrom($this->type), fn (Builder $query, ListingType $type) => $query->where('type', $type))
            ->when(is_numeric($this->budget), fn (Builder $query) => $query->where('annual_rent', '<=', (int) $this->budget))
            ->when(is_numeric($this->distance), fn (Builder $query) => $query->where('distance_km', '<=', (float) $this->distance));
    }
}; ?>

<div class="mx-auto w-full max-w-6xl space-y-6 px-5 py-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Homes near FUTA') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Vacant homes from landlords whose identity and ownership documents we have checked.') }}</flux:text>
        </div>

        @auth
            @if (auth()->user()->isStudent())
                <flux:button icon="bell" :href="route('alerts.index', array_filter(['area' => $area, 'type' => $type, 'budget' => $budget, 'distance' => $distance]))">
                    {{ __('Alert me about rooms like these') }}
                </flux:button>
            @endif
        @else
            <flux:button icon="bell" :href="route('login')">{{ __('Log in to get vacancy alerts') }}</flux:button>
        @endauth
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <flux:select wire:model.live="area" :label="__('Area')">
            <flux:select.option value="">{{ __('All areas') }}</flux:select.option>
            @foreach (ListingArea::cases() as $option)
                <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="type" :label="__('Home type')">
            <flux:select.option value="">{{ __('Any type') }}</flux:select.option>
            @foreach (ListingType::cases() as $option)
                <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model.live.debounce.400ms="budget" :label="__('Max rent per year (₦)')" type="number" min="0" inputmode="numeric" placeholder="120000" />

        <flux:select wire:model.live="distance" :label="__('Distance from campus')">
            <flux:select.option value="">{{ __('Any distance') }}</flux:select.option>
            @foreach ([1, 2, 3, 5, 10] as $kilometres)
                <flux:select.option :value="$kilometres">{{ __('Within :km km', ['km' => $kilometres]) }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="sort" :label="__('Sort by')">
            <flux:select.option value="newest">{{ __('Newest') }}</flux:select.option>
            <flux:select.option value="cheapest">{{ __('Lowest rent') }}</flux:select.option>
            <flux:select.option value="closest">{{ __('Closest to campus') }}</flux:select.option>
        </flux:select>
    </div>

    <figure class="space-y-2">
        <div
            wire:ignore
            x-data="listingMap(@js(['campus' => config('rentdirect.campus'), 'markers' => $this->markers]))"
            x-on:listings-filtered.window="show($event.detail.markers)"
            class="isolate h-80 w-full bg-zinc-200 sm:h-96"
            role="region"
            aria-label="{{ __('Map of vacant homes around FUTA') }}"
        ></div>
        <figcaption>
            <flux:text size="sm">{{ __('The dark marker is the FUTA campus. Distances are straight-line estimates.') }}</flux:text>
        </figcaption>
    </figure>

    <div class="flex items-center justify-between gap-4">
        <flux:text aria-live="polite">{{ trans_choice(':count home found|:count homes found', $this->listings->total()) }}</flux:text>
        <flux:button size="sm" variant="ghost" wire:click="clearFilters">{{ __('Show all homes') }}</flux:button>
    </div>

    @if ($this->listings->isEmpty())
        <flux:callout icon="magnifying-glass">
            <flux:callout.heading>{{ __('No vacant homes match yet') }}</flux:callout.heading>
            <flux:callout.text>{{ __('Widen the filters, or save an alert and we will tell you when a matching room is listed.') }}</flux:callout.text>
        </flux:callout>
    @else
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->listings as $listing)
                <li wire:key="listing-{{ $listing->id }}">
                    <a href="{{ route('listings.show', $listing) }}" class="group block space-y-3">
                        @if ($listing->photos->isNotEmpty())
                            <img src="{{ $listing->photos->first()->url() }}" alt="" loading="lazy" class="aspect-4/3 w-full object-cover">
                        @else
                            <div class="flex aspect-4/3 w-full items-center justify-center bg-zinc-200 text-sm text-zinc-600">{{ __('No photo yet') }}</div>
                        @endif

                        <div class="space-y-1">
                            <div class="flex items-start justify-between gap-3">
                                <flux:heading size="lg" level="2" class="group-hover:underline">{{ $listing->title }}</flux:heading>
                                <div class="whitespace-nowrap text-end">
                                    <flux:heading size="lg" class="text-accent-content">{{ $listing->formattedRent() }}</flux:heading>
                                    <flux:text size="sm">{{ __('per year') }}</flux:text>
                                </div>
                            </div>
                            <flux:text>{{ $listing->type->label() }} · {{ $listing->area->label() }} · {{ __(':km km from campus', ['km' => $listing->distance_km]) }}</flux:text>
                            <flux:text size="sm">
                                @if ($listing->landlord->received_reviews_count > 0)
                                    ★ {{ number_format($listing->landlord->received_reviews_avg_rating, 1) }}
                                    ({{ trans_choice(':count review|:count reviews', $listing->landlord->received_reviews_count) }})
                                @else
                                    {{ __('No landlord reviews yet') }}
                                @endif
                            </flux:text>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>

        <flux:pagination :paginator="$this->listings" />
    @endif
</div>
