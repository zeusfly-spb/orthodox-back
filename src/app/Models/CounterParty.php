<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Entity\Entity;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use App\Traits\HasBankAccounts;
use App\Traits\HasGallery;
use App\Traits\HasJsonAttributes;
use App\Traits\HasLegalRequisite;
use App\Traits\HasUploads;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\CounterParty
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property array $json_attributes
 * @property bool|null $is_active
 * @property string|null agreement_valid_from
 * @property string|null agreement_valid_to
 */
#[ScopedBy([BelongsToTourOperatorScope::class])]
class CounterParty extends Model
{
    use HasBankAccounts;

    /** @use HasFactory<\Database\Factories\CounterPartyFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasLegalRequisite;
    use HasUploads;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public $fillable = [
        'entity_id',
        'name',
        'type',
        'email',
        'phone',
        'description',
        'json_attributes',
        'is_active',
        'agreement_valid_from',
        'agreement_valid_to',
    ];

    /**
     * Get the Tour Operator
     */
    public function tourOperator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'json_attributes' => AsArrayObject::class,
        ];
    }
}
