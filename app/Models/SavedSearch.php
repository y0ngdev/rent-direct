<?php

namespace App\Models;

use App\Enums\ListingArea;
use App\Enums\ListingType;
use Database\Factories\SavedSearchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property ListingArea|null $area
 * @property ListingType|null $type
 * @property int|null $max_rent
 * @property float|null $max_distance_km
 */
#[Fillable(['area', 'type', 'max_rent', 'max_distance_km'])]
class SavedSearch extends Model
{
    /** @use HasFactory<SavedSearchFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'area' => ListingArea::class,
            'type' => ListingType::class,
            'max_rent' => 'integer',
            'max_distance_km' => 'float',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Limit the query to saved searches that the listing satisfies. A blank
     * criterion matches every listing.
     *
     * @param  Builder<SavedSearch>  $query
     */
    #[Scope]
    protected function matching(Builder $query, Listing $listing): void
    {
        $query
            ->where(fn (Builder $query) => $query->whereNull('area')->orWhere('area', $listing->area))
            ->where(fn (Builder $query) => $query->whereNull('type')->orWhere('type', $listing->type))
            ->where(fn (Builder $query) => $query->whereNull('max_rent')->orWhere('max_rent', '>=', $listing->annual_rent))
            ->where(fn (Builder $query) => $query->whereNull('max_distance_km')->orWhere('max_distance_km', '>=', $listing->distance_km));
    }

    public function summary(): string
    {
        return implode(' · ', array_filter([
            $this->type?->label() ?? 'Any home type',
            $this->area?->label() ?? 'All areas',
            $this->max_rent === null ? null : 'up to ₦'.number_format($this->max_rent).' a year',
            $this->max_distance_km === null ? null : 'within '.$this->max_distance_km.' km of campus',
        ]));
    }
}
