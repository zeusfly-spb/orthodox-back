<?php

declare(strict_types=1);

namespace App\Models\Entity;

use Aliziodev\LaravelTaxonomy\Traits\HasTaxonomy;
use App\Models\ReferenceTaxonomy;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Traits\HasBankAccounts;
use App\Traits\HasGallery;
use App\Traits\HasGeoArea;
use App\Traits\HasGeoLocation;
use App\Traits\HasJsonAttributes;
use App\Traits\HasLegalRequisite;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\Entity
 *
 * @property int $id
 * @property string $title
 * @property string $type
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property array $json_attributes
 * @property int|null $seats
 * @property string|null agreement_valid_from
 * @property string|null agreement_valid_to
 * @property bool|null $is_active
 */
#[ScopedBy([BelongsToTourOperatorScope::class])]
class Entity extends Model
{
    use HasBankAccounts;

    /** @use HasFactory<\Database\Factories\Entity\EntityFactory> */
    use HasFactory;

    use HasGallery;
    use HasGeoArea;
    use HasGeoLocation;
    use HasJsonAttributes;
    use HasLegalRequisite;
    use HasTaxonomy;
    use HasUploads;
    use HasUuid;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'email',
        'phone',
        'description',
        'json_attributes',
        'is_active',
        'entity_type_id',
        'seats',
        'agreement_valid_from',
        'agreement_valid_to',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        // 'geoLocation',
        // 'geoArea',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'json_attributes' => AsArrayObject::class,
    ];

    public function entityType(): MorphToMany // : BelongsTo
    {
        // return $this->belongsTo(EntityType::class);
        return $this->morphToMany(
            ReferenceTaxonomy::class,
            'taxonomable',
            config('taxonomy.table_names.taxonomables', 'taxonomables'),
            'taxonomable_id',
            'taxonomy_id',
        )->where('type', __FUNCTION__)->where('taxonomable_type', static::class);
    }
}
