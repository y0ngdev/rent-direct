<?php

use App\Enums\ListingArea;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\ListingPhoto;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Title('Listing details')] class extends Component {
    use WithFileUploads;

    #[Locked]
    public ?int $listingId = null;

    public string $title = '';

    public string $description = '';

    public string $type = '';

    public string $area = '';

    public string $address = '';

    public string $annual_rent = '';

    public string $latitude = '';

    public string $longitude = '';

    /** @var array<int, TemporaryUploadedFile> */
    public array $photos = [];

    public function mount(?Listing $listing = null): void
    {
        abort_unless(Auth::user()->isLandlord(), 403);

        if (! Auth::user()->isVerified()) {
            $this->redirectRoute('verification.edit');

            return;
        }

        if (! $listing?->exists) {
            return;
        }

        Gate::authorize('update', $listing);

        $this->listingId = $listing->id;
        $this->title = $listing->title;
        $this->description = $listing->description;
        $this->type = $listing->type->value;
        $this->area = $listing->area->value;
        $this->address = $listing->address;
        $this->annual_rent = (string) $listing->annual_rent;
        $this->latitude = (string) $listing->latitude;
        $this->longitude = (string) $listing->longitude;
    }

    /** @return Collection<int, ListingPhoto>|\Illuminate\Support\Collection<int, never> */
    #[Computed]
    public function existingPhotos(): \Illuminate\Support\Collection
    {
        return $this->listingId === null
            ? collect()
            : Auth::user()->listings()->findOrFail($this->listingId)->photos;
    }

    public function save(): void
    {
        $listing = $this->listingId === null ? new Listing : Auth::user()->listings()->findOrFail($this->listingId);

        $listing->exists
            ? Gate::authorize('update', $listing)
            : Gate::authorize('create', Listing::class);

        $existingCount = $this->existingPhotos->count();
        $maximumPhotos = (int) config('rentdirect.max_photos');

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'type' => ['required', Rule::enum(ListingType::class)],
            'area' => ['required', Rule::enum(ListingArea::class)],
            'address' => ['required', 'string', 'max:255'],
            'annual_rent' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'latitude' => ['required', 'numeric', 'between:'.implode(',', config('rentdirect.bounds.latitude'))],
            'longitude' => ['required', 'numeric', 'between:'.implode(',', config('rentdirect.bounds.longitude'))],
            'photos' => [$existingCount === 0 ? 'required' : 'nullable', 'array', 'max:'.max(0, $maximumPhotos - $existingCount)],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'photos.required' => __('Add at least one real photo of the home.'),
            'photos.max' => __('A listing can have up to :count photos.', ['count' => $maximumPhotos]),
            'latitude.required' => __('Pin the home on the map.'),
            'latitude.between' => __('Pin a location in Akure.'),
            'longitude.between' => __('Pin a location in Akure.'),
        ]);

        $isNew = ! $listing->exists;

        DB::transaction(function () use ($listing, $validated, $isNew): void {
            $listing->fill(collect($validated)->except('photos')->all());

            if ($isNew) {
                $listing->landlord()->associate(Auth::user());
            }

            $listing->save();

            foreach ($this->photos as $photo) {
                $listing->photos()->create(['path' => $photo->store("listings/{$listing->id}", 'public')]);
            }

            if ($isNew) {
                $listing->announceVacancy();
            }
        });

        Flux::toast(variant: 'success', text: $isNew ? __('Your home is listed.') : __('Listing updated.'));

        $this->redirectRoute('landlord.listings', navigate: true);
    }

    public function removePhoto(int $photoId): void
    {
        $listing = Auth::user()->listings()->findOrFail($this->listingId);

        Gate::authorize('update', $listing);

        $photo = $listing->photos()->findOrFail($photoId);

        if ($listing->photos()->count() === 1) {
            $this->addError('photos', __('Keep at least one photo. Upload a replacement and save first.'));

            return;
        }

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        unset($this->existingPhotos);
    }
}; ?>

<div class="mx-auto w-full max-w-3xl space-y-6">
    <div>
        <flux:heading size="xl" level="1">{{ $listingId ? __('Edit listing') : __('List a home') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Students see exactly what you enter here, so use real photos and the full yearly rent.') }}</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:input wire:model="title" :label="__('Title')" required :placeholder="__('Modern self-con room')" />

        <div class="grid gap-4 sm:grid-cols-3">
            <flux:select wire:model="type" :label="__('Home type')" required>
                <flux:select.option value="">{{ __('Choose a type') }}</flux:select.option>
                @foreach (ListingType::cases() as $option)
                    <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="area" :label="__('Area')" required>
                <flux:select.option value="">{{ __('Choose an area') }}</flux:select.option>
                @foreach (ListingArea::cases() as $option)
                    <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="annual_rent" :label="__('Rent per year (₦)')" type="number" min="1000" inputmode="numeric" required />
        </div>

        <flux:input wire:model="address" :label="__('Address or nearest landmark')" required />

        <flux:textarea wire:model="description" :label="__('Details')" rows="5" required :placeholder="__('Water, power, toilet and kitchen, extra charges, house rules…')" />

        <div class="space-y-3">
            <flux:heading level="2">{{ __('Pin the home on the map') }}</flux:heading>
            <flux:text>{{ __('Click the map where the building is. You can also type the coordinates.') }}</flux:text>
            <div
                wire:ignore
                x-data="locationPicker(@js(['campus' => config('rentdirect.campus')]))"
                class="isolate h-72 w-full bg-zinc-200"
                role="region"
                aria-label="{{ __('Map for choosing the location of the home') }}"
            ></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model.blur="latitude" :label="__('Latitude')" type="number" step="any" required />
                <flux:input wire:model.blur="longitude" :label="__('Longitude')" type="number" step="any" required />
            </div>
        </div>

        <div class="space-y-3">
            <flux:input wire:model="photos" :label="__('Photos')" type="file" accept="image/jpeg,image/png,image/webp" multiple />
            <flux:text size="sm">{{ __('Up to :count photos, 4 MB each.', ['count' => config('rentdirect.max_photos')]) }}</flux:text>
            <flux:text size="sm" wire:loading wire:target="photos">{{ __('Uploading…') }}</flux:text>
            @foreach ($errors->get('photos.*') as $messages)
                <flux:text size="sm" class="!text-red-600">{{ $messages[0] }}</flux:text>
            @endforeach

            @if ($this->existingPhotos->isNotEmpty())
                <ul class="flex flex-wrap gap-3">
                    @foreach ($this->existingPhotos as $photo)
                        <li wire:key="photo-{{ $photo->id }}" class="space-y-1">
                            <img src="{{ $photo->url() }}" alt="{{ __('Photo :number', ['number' => $loop->iteration]) }}" class="size-24 object-cover">
                            <flux:button size="xs" variant="ghost" wire:click="removePhoto({{ $photo->id }})">{{ __('Remove') }}</flux:button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex gap-3">
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="photos, save">
                {{ $listingId ? __('Save changes') : __('Publish listing') }}
            </flux:button>
            <flux:button variant="ghost" :href="route('landlord.listings')" wire:navigate>{{ __('Cancel') }}</flux:button>
        </div>
    </form>
</div>
