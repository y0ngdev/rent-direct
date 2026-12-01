<x-layouts::app :title="__('Dashboard')">
    <div class="mx-auto w-full max-w-5xl space-y-8">
        <div>
            <flux:heading size="xl" level="1">{{ __('Welcome, :name', ['name' => $user->name]) }}</flux:heading>
            <flux:text class="mt-1">{{ $user->role->label() }}</flux:text>
        </div>

        @unless ($user->isAdmin())
            @if (! $verification)
                <flux:callout icon="shield-exclamation" color="amber">
                    <flux:callout.heading>{{ __('Verify your account') }}</flux:callout.heading>
                    <flux:callout.text>
                        {{ $user->isLandlord()
                            ? __('Submit your NIN, property document and proof of ownership before listing a home.')
                            : __('Submit your matric number and student ID before messaging landlords.') }}
                        <flux:callout.link :href="route('verification.edit')" wire:navigate>{{ __('Start verification') }}</flux:callout.link>
                    </flux:callout.text>
                </flux:callout>
            @elseif ($verification->status !== App\Enums\VerificationStatus::Approved)
                <flux:callout icon="clock" :color="$verification->status->color()">
                    <flux:callout.heading>{{ __('Verification: :status', ['status' => $verification->status->label()]) }}</flux:callout.heading>
                    <flux:callout.text>
                        {{ $verification->rejection_reason ?? __('We will notify you when an administrator has reviewed your documents.') }}
                        <flux:callout.link :href="route('verification.edit')" wire:navigate>{{ __('View details') }}</flux:callout.link>
                    </flux:callout.text>
                </flux:callout>
            @else
                <flux:badge color="green" icon="check-badge">{{ __('Verified account') }}</flux:badge>
            @endif
        @endunless

        <ul class="grid gap-4 sm:grid-cols-2">
            @foreach ($steps as $step)
                <li>
                    <flux:card class="flex h-full flex-col items-start gap-3">
                        <flux:heading level="2">{{ $step['title'] }}</flux:heading>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-semibold tabular-nums">{{ $step['count'] }}</span>
                            <flux:text>{{ $step['caption'] }}</flux:text>
                        </div>
                        <flux:spacer />
                        <flux:button size="sm" :href="$step['url']">{{ $step['action'] }}</flux:button>
                    </flux:card>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts::app>
