<?php

use App\Actions\SubmitVerification;
use App\Concerns\VerificationValidationRules;
use App\Enums\VerificationStatus;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Verification')] class extends Component {
    use VerificationValidationRules, WithFileUploads;

    public string $nin = '';

    public string $matric_number = '';

    public $student_id = null;

    public $property_document = null;

    public $ownership_proof = null;

    public function mount(): void
    {
        abort_if(Auth::user()->isAdmin(), 403);
    }

    #[Computed]
    public function verification(): ?Verification
    {
        return Auth::user()->verification()->first();
    }

    public function submit(SubmitVerification $submitVerification): void
    {
        $user = Auth::user();

        abort_if($user->isAdmin(), 403);

        $this->matric_number = $this->normalizeMatricNumber($this->matric_number);

        $validated = $this->validate(
            $user->isLandlord() ? $this->landlordVerificationRules() : $this->studentVerificationRules($user->id),
            $this->verificationMessages(),
        );

        $submitVerification->handle($user, $validated);

        $this->reset();
        unset($this->verification);
    }
}; ?>

<div class="mx-auto w-full max-w-2xl space-y-6">
    <div>
        <flux:heading size="xl" level="1">{{ auth()->user()->isLandlord() ? __('Landlord verification') : __('Student ID verification') }}</flux:heading>
        <flux:text class="mt-1">
            {{ auth()->user()->isLandlord()
                ? __('We check your NIN, property document and proof of ownership before you can list a home.')
                : __('We check your FUTA matric number and student ID before you can message landlords.') }}
        </flux:text>
    </div>

    @if ($this->verification && $this->verification->status !== VerificationStatus::Rejected)
        <div @if ($this->verification->status === VerificationStatus::Pending) wire:poll.15s @endif class="space-y-4">
            <flux:badge :color="$this->verification->status->color()">{{ $this->verification->status->label() }}</flux:badge>

            <flux:text>
                {{ $this->verification->status === VerificationStatus::Approved
                    ? __('Your documents were approved. There is nothing else to do.')
                    : __('An administrator is reviewing your documents. We will notify you of the decision.') }}
            </flux:text>

            @if ($this->verification->matric_number)
                <flux:text>{{ __('Matric number: :number', ['number' => $this->verification->matric_number]) }}</flux:text>
            @endif

            <ul class="space-y-1">
                @foreach ($this->verification->uploadedDocuments() as $document)
                    <li wire:key="document-{{ $document }}">
                        <flux:link :href="route('verification.document', [$this->verification, $document])" target="_blank">
                            {{ __('View :document', ['document' => str_replace('-', ' ', $document)]) }}
                        </flux:link>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        @if ($this->verification)
            <flux:callout icon="x-circle" color="red">
                <flux:callout.heading>{{ __('Your documents were not approved') }}</flux:callout.heading>
                <flux:callout.text>{{ $this->verification->rejection_reason }} {{ __('Send corrected documents below.') }}</flux:callout.text>
            </flux:callout>
        @endif

        <form wire:submit="submit" class="space-y-6">
            @if (auth()->user()->isLandlord())
                <flux:input wire:model="nin" :label="__('National Identification Number (NIN)')" inputmode="numeric" maxlength="11" required />
                <flux:input wire:model="property_document" :label="__('Property document')" type="file" accept=".jpg,.jpeg,.png,.pdf" required />
                <flux:input wire:model="ownership_proof" :label="__('Proof of ownership')" type="file" accept=".jpg,.jpeg,.png,.pdf" required />
            @else
                <flux:input wire:model="matric_number" :label="__('FUTA matric number')" placeholder="CVE/21/1234" required />
                <flux:input wire:model="student_id" :label="__('Student ID card')" type="file" accept=".jpg,.jpeg,.png,.pdf" required />
            @endif

            <flux:text size="sm">{{ __('JPG, PNG or PDF, up to 5 MB each. Only you and our administrators can open these files.') }}</flux:text>
            <flux:text size="sm" wire:loading wire:target="student_id, property_document, ownership_proof">{{ __('Uploading…') }}</flux:text>

            <flux:button type="submit" variant="primary" wire:loading.attr="disabled">{{ __('Send for review') }}</flux:button>
        </form>
    @endif
</div>
