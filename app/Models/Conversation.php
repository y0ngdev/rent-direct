<?php

namespace App\Models;

use Database\Factories\ConversationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $listing_id
 * @property int $student_id
 * @property Carbon|null $last_message_at
 * @property-read Listing $listing
 * @property-read User $student
 * @property-read Message|null $latestMessage
 */
#[Fillable(['student_id'])]
class Conversation extends Model
{
    /** @use HasFactory<ConversationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Listing, $this> */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    /** @return BelongsTo<User, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** @return HasMany<Message, $this> */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /** @return HasOne<Message, $this> */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /** @return HasMany<Deal, $this> */
    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    /**
     * Limit the query to conversations the user takes part in, as student or landlord.
     *
     * @param  Builder<Conversation>  $query
     */
    #[Scope]
    protected function forUser(Builder $query, User $user): void
    {
        $query->where(function (Builder $query) use ($user): void {
            $query->where('student_id', $user->id)
                ->orWhereHas('listing', function (Builder $listing) use ($user): void {
                    $listing->where('landlord_id', $user->id);
                });
        });
    }

    public function hasParticipant(User $user): bool
    {
        return $this->student_id === $user->id || $this->listing->landlord_id === $user->id;
    }

    /**
     * Get the participant on the other side of the conversation from the given user.
     */
    public function counterparty(User $user): User
    {
        return $this->student_id === $user->id ? $this->listing->landlord : $this->student;
    }

    /**
     * Add a message from one of the participants.
     */
    public function addMessage(User $sender, string $body): Message
    {
        $message = new Message(['body' => $body]);
        $message->sender()->associate($sender);

        $this->messages()->save($message);
        $this->forceFill(['last_message_at' => now()])->save();

        return $message;
    }

    /**
     * Mark everything the other participant sent as read.
     */
    public function markReadBy(User $user): void
    {
        $this->messages()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->update(['read_at' => now()]);
    }
}
