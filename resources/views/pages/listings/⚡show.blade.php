<?php

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::public')] class extends Component {
    public Listing $listing;

    public string $message = '';

    public function mount(Listing $listing): void
    {
        abort_unless(Gate::allows('view', $listing), 404);

        $this->listing = $listing;
    }

    /**
     * Start, or continue, a direct conversation with the landlord.
     */
    public function contact(): void
    {
        Gate::authorize('create', [Conversation::class, $this->listing]);

        $this->validate(['message' => ['required', 'string', 'max:2000']]);

        $student = Auth::user();

        if (! RateLimiter::attempt("messages:{$student->id}", 20, fn () => true)) {
            throw ValidationException::withMessages([
                'message' => __('You are sending messages too quickly. Wait a minute and try again.'),
            ]);
        }

        $conversation = $this->listing->conversations()->createOrFirst(['student_id' => $student->id]);
        $conversation->addMessage($student, $this->message);

        $this->redirectRoute('messages.show', $conversation);
    }

    #[Computed]
    public function conversation(): ?Conversation
    {
        return Auth::check()
            ? $this->listing->conversations()->where('student_id', Auth::id())->first()
            : null;
    }

    /** @return Collection<int, Review> */
    #[Computed]
    public function reviews(): Collection
    {
        return $this->listing->landlord->receivedReviews()->with('student')->latest()->limit(10)->get();
    }

    #[Computed]
    public function averageRating(): ?float
    {
        $average = $this->listing->landlord->receivedReviews()->avg('rating');

        return $average === null ? null : (float) $average;
    }

    public function render()
    {
        return $this->view()->title($this->listing->title);
    }
}; ?>

<div class="mx-auto w-full max-w-6xl space-y-8 px-5 py-8">
    <div>
        <flux:link :href="route('listings.index')">← {{ __('All homes') }}</flux:link>
    </div>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="space-y-2">
            <flux:heading size="xl" level="1">{{ $listing->title }}</flux:heading>
            <flux:text>{{ $listing->address }} · {{ $listing->area->label() }} · {{ __(':km km from campus', ['km' => $listing->distance_km]) }}</flux:text>
            <div class="flex flex-wrap gap-2">
                <flux:badge>{{ $listing->type->label() }}</flux:badge>
                <flux:badge :color="$listing->status->color()">{{ $listing->status->label() }}</flux:badge>
                @if ($listing->landlord->isVerified())
                    <flux:badge color="green" icon="check-badge">{{ __('Verified landlord') }}</flux:badge>
                @endif
            </div>
        </div>
        <div class="text-end">
            <flux:heading size="xl" class="text-accent-content">{{ $listing->formattedRent() }}</flux:heading>
            <flux:text>{{ __('per year') }}</flux:text>
        </div>
    </div>

    @if ($listing->photos->isNotEmpty())
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ($listing->photos as $photo)
                <li wire:key="photo-{{ $photo->id }}" @class(['sm:col-span-2' => $loop->first])>
                    <img
                        src="{{ $photo->url() }}"
                        alt="{{ __('Photo :number of :home', ['number' => $loop->iteration, 'home' => $listing->title]) }}"
                        @class(['w-full object-cover', 'max-h-128 aspect-video' => $loop->first, 'aspect-4/3' => ! $loop->first])
                    >
                </li>
            @endforeach
        </ul>
    @else
        <div class="flex h-48 items-center justify-center bg-zinc-200 text-sm text-zinc-600">{{ __('The landlord has not added photos yet.') }}</div>
    @endif

    <div class="grid gap-10 lg:grid-cols-[2fr_1fr]">
        <div class="space-y-8">
            <section class="space-y-2">
                <flux:heading size="lg" level="2">{{ __('About this home') }}</flux:heading>
                <flux:text class="whitespace-pre-line">{{ $listing->description }}</flux:text>
            </section>

            <section class="space-y-2">
                <flux:heading size="lg" level="2">{{ __('Location') }}</flux:heading>
                <div
                    wire:ignore
                    x-data="listingMap(@js([
                        'campus' => config('rentdirect.campus'),
                        'markers' => [[
                            'title' => $listing->title,
                            'rent' => $listing->formattedRent().' a year',
                            'url' => route('listings.show', $listing),
                            'latitude' => $listing->latitude,
                            'longitude' => $listing->longitude,
                        ]],
                    ]))"
                    class="isolate h-72 w-full bg-zinc-200"
                    role="region"
                    aria-label="{{ __('Map showing this home and the FUTA campus') }}"
                ></div>
            </section>

            <section class="space-y-4">
                <flux:heading size="lg" level="2">{{ __('Reviews of this landlord') }}</flux:heading>

                @if ($this->averageRating !== null)
                    <flux:text>★ {{ __(':rating out of 5', ['rating' => number_format($this->averageRating, 1)]) }}</flux:text>
                @endif

                @forelse ($this->reviews as $review)
                    <div wire:key="review-{{ $review->id }}" class="space-y-1">
                        <flux:heading>
                            <span aria-hidden="true">{{ str_repeat('★', $review->rating).str_repeat('☆', 5 - $review->rating) }}</span>
                            <span class="sr-only">{{ __(':rating out of 5', ['rating' => $review->rating]) }}</span>
                            · {{ $review->student->name }}
                        </flux:heading>
                        @if ($review->comment)
                            <flux:text>{{ $review->comment }}</flux:text>
                        @endif
                        <flux:text size="sm">{{ $review->created_at->format('j M Y') }}</flux:text>
                    </div>
                @empty
                    <flux:text>{{ __('No reviews yet. Students can rate a landlord after agreeing a deal.') }}</flux:text>
                @endforelse
            </section>
        </div>

        <aside class="space-y-4 self-start bg-zinc-100 p-5 dark:bg-zinc-900">
            <flux:heading size="lg" level="2">{{ __('Landlord: :name', ['name' => $listing->landlord->name]) }}</flux:heading>

            @guest
                <flux:text>{{ __('Log in as a verified student to message the landlord directly.') }}</flux:text>
                <flux:button variant="primary" :href="route('login')" class="w-full">{{ __('Log in to message') }}</flux:button>
            @else
                @if ($this->conversation)
                    <flux:text>{{ __('You are already talking to this landlord.') }}</flux:text>
                    <flux:button variant="primary" :href="route('messages.show', $this->conversation)" class="w-full">{{ __('Open conversation') }}</flux:button>
                @elseif (auth()->id() === $listing->landlord_id)
                    <flux:text>{{ __('This is your listing.') }}</flux:text>
                    <flux:button :href="route('landlord.listings.edit', $listing)" class="w-full">{{ __('Edit listing') }}</flux:button>
                @elseif (auth()->user()->can('create', [App\Models\Conversation::class, $listing]))
                    <form wire:submit="contact" class="space-y-4">
                        <flux:textarea wire:model="message" :label="__('Your message')" rows="4" required :placeholder="__('Hello, is this room still available? When can I see it?')" />
                        <flux:button type="submit" variant="primary" class="w-full">{{ __('Send message') }}</flux:button>
                    </form>
                @elseif (auth()->user()->isStudent() && ! auth()->user()->isVerified())
                    <flux:text>{{ __('We need to verify your student ID before you can message landlords.') }}</flux:text>
                    <flux:button variant="primary" :href="route('verification.edit')" class="w-full">{{ __('Check verification') }}</flux:button>
                @else
                    <flux:text>{{ __('Only verified students can message about vacant homes.') }}</flux:text>
                @endif
            @endguest

            <flux:text size="sm">{{ __('Deal with the owner directly. No caretaker or agent fee is needed to send a message.') }}</flux:text>
        </aside>
    </div>
</div>
