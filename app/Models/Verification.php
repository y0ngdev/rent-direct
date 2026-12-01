<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Database\Factories\VerificationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property VerificationStatus $status
 * @property string|null $nin
 * @property string|null $matric_number
 * @property string|null $student_id_path
 * @property string|null $property_document_path
 * @property string|null $ownership_proof_path
 * @property string|null $rejection_reason
 * @property int|null $reviewed_by
 * @property Carbon|null $reviewed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
#[Fillable(['nin', 'matric_number', 'student_id_path', 'property_document_path', 'ownership_proof_path'])]
#[Hidden(['nin', 'student_id_path', 'property_document_path', 'ownership_proof_path'])]
class Verification extends Model
{
    /** @use HasFactory<VerificationFactory> */
    use HasFactory;

    /**
     * The documents that may be stored on a verification, keyed by their URL name.
     */
    public const DOCUMENTS = [
        'student-id' => 'student_id_path',
        'property-document' => 'property_document_path',
        'ownership-proof' => 'ownership_proof_path',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => VerificationStatus::class,
            'nin' => 'encrypted',
            'reviewed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the URL names of the documents that were uploaded.
     *
     * @return array<int, string>
     */
    public function uploadedDocuments(): array
    {
        return array_keys(array_filter(
            self::DOCUMENTS,
            fn (string $column): bool => filled($this->getAttribute($column)),
        ));
    }
}
