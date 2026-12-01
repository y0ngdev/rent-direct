<?php

use App\Actions\ReviewVerification;
use App\Enums\VerificationStatus;
use App\Models\Verification;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Review verifications')] class extends Component {
    use WithPagination;

    #[Url]
    public string $status = 'pending';

    /** @var array<int, string> */
    public array $reasons = [];

    public function mount(): void
    {
        Gate::authorize('viewAny', Verification::class);
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    /** @return LengthAwarePaginator<int, Verification> */
    #[Computed]
    public function verifications(): LengthAwarePaginator
    {
        return Verification::query()
            ->with('user')
            ->where('status', VerificationStatus::tryFrom($this->status) ?? VerificationStatus::Pending)
            ->oldest('updated_at')
            ->paginate(10);
    }

    public function approve(int $verificationId, ReviewVerification $reviewVerification): void
    {
        $verification = Verification::query()->findOrFail($verificationId);

        Gate::authorize('review', $verification);

        $reviewVerification->handle($verification, Auth::user(), VerificationStatus::Approved);

        unset($this->verifications);

        Flux::toast(variant: 'success', text: __('Verification approved.'));
    }

    public function reject(int $verificationId, ReviewVerification $reviewVerification): void
    {
        $verification = Verification::query()->findOrFail($verificationId);

        Gate::authorize('review', $verification);

        $this->validate(
            ["reasons.{$verificationId}" => ['required', 'string', 'max:500']],
            ["reasons.{$verificationId}.required" => __('Tell the applicant what to fix.')],
        );

        $reviewVerification->handle($verification, Auth::user(), VerificationStatus::Rejected, $this->reasons[$verificationId]);

        unset($this->verifications, $this->reasons[$verificationId]);

        Flux::toast(variant: 'success', text: __('Verification rejected.'));
    }
}; ?>

<div class="mx-auto w-full max-w-4xl space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <flux:heading size="xl" level="1">{{ __('Review verifications') }}</flux:heading>

        <flux:select wire:model.live="status" :label="__('Status')" class="max-w-56">
            @foreach (VerificationStatus::cases() as $option)
                <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    @forelse ($this->verifications as $verification)
        <flux:card wire:key="verification-{{ $verification->id }}" class="space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <flux:heading level="2">{{ $verification->user->name }}</flux:heading>
                    <flux:text>{{ $verification->user->email }} · {{ $verification->user->role->label() }}</flux:text>
                </div>
                <flux:badge :color="$verification->status->color()">{{ $verification->status->label() }}</flux:badge>
            </div>

            @if ($verification->nin)
                <flux:text>{{ __('NIN: :nin', ['nin' => $verification->nin]) }}</flux:text>
            @endif
            @if ($verification->matric_number)
                <flux:text>{{ __('Matric number: :number', ['number' => $verification->matric_number]) }}</flux:text>
            @endif

            <div class="flex flex-wrap gap-4">
                @foreach ($verification->uploadedDocuments() as $document)
                    <flux:link wire:key="document-{{ $verification->id }}-{{ $document }}" :href="route('verification.document', [$verification, $document])" target="_blank">
                        {{ __('Open :document', ['document' => str_replace('-', ' ', $document)]) }}
                    </flux:link>
                @endforeach
            </div>

            @if ($verification->status === VerificationStatus::Pending)
                <div class="space-y-3">
                    <flux:input wire:model="reasons.{{ $verification->id }}" :label="__('Reason, if rejecting')" />
                    <div class="flex gap-2">
                        <flux:button variant="primary" wire:click="approve({{ $verification->id }})">{{ __('Approve') }}</flux:button>
                        <flux:button variant="danger" wire:click="reject({{ $verification->id }})">{{ __('Reject') }}</flux:button>
                    </div>
                </div>
            @elseif ($verification->rejection_reason)
                <flux:text>{{ __('Reason: :reason', ['reason' => $verification->rejection_reason]) }}</flux:text>
            @endif
        </flux:card>
    @empty
        <flux:text>{{ __('Nothing to show here.') }}</flux:text>
    @endforelse

    <flux:pagination :paginator="$this->verifications" />
</div>
