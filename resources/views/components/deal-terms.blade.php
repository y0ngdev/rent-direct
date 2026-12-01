@props(['deal'])

<div class="space-y-2">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <flux:heading>{{ __(':rent a year', ['rent' => $deal->formattedRent()]) }}</flux:heading>
        <flux:badge size="sm" :color="$deal->status->color()">{{ $deal->status->label() }}</flux:badge>
    </div>
    <flux:text>
        {{ __('Move in :date, for :months months', ['date' => $deal->move_in_date->format('j M Y'), 'months' => $deal->duration_months]) }}
    </flux:text>
    <flux:text class="whitespace-pre-line">{{ $deal->terms }}</flux:text>
    <flux:text size="sm">
        {{ __('Proposed by :name on :date', ['name' => $deal->proposer->name, 'date' => $deal->created_at->format('j M Y')]) }}
        @if ($deal->responded_at)
            · {{ __('closed :date', ['date' => $deal->responded_at->format('j M Y')]) }}
        @endif
    </flux:text>
</div>
