<?php

namespace App\Models;

use App\Enums\DealStatus;
use App\Enums\ListingArea;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\VerificationStatus;
use App\Jobs\SendVacancyAlerts;
use App\Notifications\DealUpdated;
use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $landlord_id
 * @property string $title
 * @property string $description
 * @property ListingType $type
 * @property ListingArea $area
 * @property string $address
 * @property int $annual_rent
 * @property float $latitude
 * @property float $longitude
 * @property float $distance_km
 * @property ListingStatus $status
 * @property Carbon|null $alerted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $landlord
 * @property-read Collection<int, ListingPhoto> $photos
 */
#[Fillable(['title', 'description', 'type', 'area', 'address', 'annual_rent', 'latitude', 'longitude'])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    /**
     * The model's default attribute values.
     *
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => 'available',
    ];

    protected static function booted(): void
    {
        static::saving(function (Listing $listing): void {
            $listing->distance_km = self::distanceFromCampus($listing->latitude, $listing->longitude);
        });

        static::deleting(function (Listing $listing): void {
            Storage::disk('public')->delete($listing->photos()->pluck('path')->all());
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ListingType::class,
            'area' => ListingArea::class,
            'status' => ListingStatus::class,
            'annual_rent' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'distance_km' => 'float',
            'alerted_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    /** @return HasMany<ListingPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('id');
    }

    /** @return HasMany<Conversation, $this> */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * Limit the query to listings the public may browse: vacant homes owned by verified landlords.
     *
     * @param  Builder<Listing>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('status', ListingStatus::Available)
            ->whereHas('landlord.verification', function (Builder $verification): void {
                $verification->where('status', VerificationStatus::Approved);
            });
    }

    /**
     * Load what a listing card shows: its photos and the landlord's rating.
     *
     * @param  Builder<Listing>  $query
     */
    #[Scope]
    protected function withCardDetails(Builder $query): void
    {
        $query->with([
            'photos',
            'landlord' => fn ($landlord) => $landlord
                ->withAvg('receivedReviews', 'rating')
                ->withCount('receivedReviews'),
        ]);
    }

    public function isVisible(): bool
    {
        return $this->status === ListingStatus::Available && $this->landlord->isVerified();
    }

    /**
     * Determine whether any student has agreed a deal on this listing.
     */
    public function hasAgreedDeal(): bool
    {
        return Deal::query()->agreed()->forListing($this)->exists();
    }

    /**
     * Take the home off the market, declining every proposal still waiting for a reply.
     */
    public function markRented(): void
    {
        $this->forceFill(['status' => ListingStatus::Rented])->save();

        Deal::query()->proposed()->forListing($this)->with('conversation.student')->get()
            ->each(function (Deal $deal): void {
                $deal->forceFill(['status' => DealStatus::Declined, 'responded_at' => now()])->save();

                $deal->conversation->student->notify(
                    new DealUpdated($deal, __('A home you were discussing has been rented')),
                );
            });
    }

    /**
     * Alert students about this vacancy, at most once a day per listing.
     */
    public function announceVacancy(): void
    {
        if ($this->alerted_at?->isAfter(now()->subDay())) {
            return;
        }

        $this->forceFill(['alerted_at' => now()])->save();

        SendVacancyAlerts::dispatch($this)->afterCommit();
    }

    public function formattedRent(): string
    {
        return '₦'.number_format($this->annual_rent);
    }

    /**
     * Get the straight-line distance in kilometres between a point and the FUTA campus.
     */
    public static function distanceFromCampus(float $latitude, float $longitude): float
    {
        $campusLatitude = deg2rad((float) config('rentdirect.campus.latitude'));
        $campusLongitude = deg2rad((float) config('rentdirect.campus.longitude'));
        $latitude = deg2rad($latitude);
        $longitude = deg2rad($longitude);

        $haversine = sin(($latitude - $campusLatitude) / 2) ** 2
            + cos($campusLatitude) * cos($latitude) * sin(($longitude - $campusLongitude) / 2) ** 2;

        return round(2 * 6371 * asin(min(1.0, sqrt($haversine))), 2);
    }
}
