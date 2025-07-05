<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasCategory;
use App\Traits\HasGallery;
use App\Traits\HasGeoArea;
use App\Traits\HasGeoLocation;
use App\Traits\HasJsonAttributes;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\Entity
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $inn
 * @property string|null $ogrn
 * @property string|null $kpp
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property string|null $legal_address
 * @property string|null $real_address
 * @property string|null $location
 * @property int|null $seats
 * @property bool|null $is_active
 */
class Entity extends Model
{
    use HasCategory;
    use HasCategory;

    /** @use HasFactory<\Database\Factories\EntityFactory> */
    use HasFactory;

    use HasGallery;
    use HasGeoArea;
    use HasGeoLocation;
    use HasJsonAttributes;
    use HasUploads;
    use HasUuid;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'entity_type_id',
        'inn',
        'ogrn',
        'kpp',
        'okpo',
        'email',
        'phone',
        'description',
        'legal_address',
        'real_address',
        'seats',
        'json_attributes',
        'is_active',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        'geoLocation',
        'geoArea',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'json_attributes' => AsArrayObject::class,
    ];

    public function entity_type(): BelongsTo
    {
        return $this->belongsTo(EntityType::class);
    }
}
