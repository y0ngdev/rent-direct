@props([
    'listing',
    'level' => 2,
])

{{-- Expects a listing loaded with the withCardDetails scope. --}}
<a href="{{ route('listings.show', $listing) }}" {{ $attributes->class('group block space-y-3') }}>
    @if ($listing->photos->isNotEmpty())
        <img src="{{ $listing->photos->first()->url() }}" alt="" loading="lazy" class="aspect-4/3 w-full object-cover">
    @else
        <div class="flex aspect-4/3 w-full items-center justify-center bg-zinc-200 text-sm text-zinc-600">{{ __('No photo yet') }}</div>
    @endif

    <div class="space-y-1">
        <div class="flex items-start justify-between gap-3">
            <flux:heading size="lg" :level="$level" class="group-hover:underline">{{ $listing->title }}</flux:heading>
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
