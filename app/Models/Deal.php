<?php

namespace App\Models;

use App\Enums\DealStatus;
use Database\Factories\DealFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $conversation_id
 * @property int $proposed_by
 * @property int $annual_rent
 * @property Carbon $move_in_date
 * @property int $duration_months
 * @property string $terms
 * @property DealStatus $status
 * @property Carbon|null $responded_at
 * @property Carbon|null $created_at
 * @property-read Conversation $conversation
 * @property-read User $proposer
 * @property-read Review|null $review
 */
#[Fillable(['annual_rent', 'move_in_date', 'duration_months', 'terms'])]
class Deal extends Model
{
    /** @use HasFactory<DealFactory> */
    use HasFactory;

    /**
     * The model's default attribute values.
     *
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => 'proposed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annual_rent' => 'integer',
            'move_in_date' => 'date',
            'duration_months' => 'integer',
            'status' => DealStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Conversation, $this> */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** @return BelongsTo<User, $this> */
    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    /** @return HasOne<Review, $this> */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /** @param  Builder<Deal>  $query */
    #[Scope]
    protected function proposed(Builder $query): void
    {
        $query->where('status', DealStatus::Proposed);
    }

    /** @param  Builder<Deal>  $query */
    #[Scope]
    protected function agreed(Builder $query): void
    {
        $query->where('status', DealStatus::Accepted);
    }

    /** @param  Builder<Deal>  $query */
    #[Scope]
    protected function forListing(Builder $query, Listing $listing): void
    {
        $query->whereIn('conversation_id', $listing->conversations()->select('id'));
    }

    public function formattedRent(): string
    {
        return '₦'.number_format($this->annual_rent);
    }
}
