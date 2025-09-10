<?php

declare(strict_types=1);

namespace App\Models\Geo;

use App\Traits\HasJsonAttributes;
use Clickbar\Magellan\Data\Geometries\Geometry;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * App\Models\Geo\GeoArea
 *
 * @property int $id
 * @property int $locatable_id
 * @property string $locatable_type
 * @property Geometry $coordinates
 */
class GeoArea extends Model
{
    /** @use HasFactory<\Database\Factories\Geo\GeoAreaFactory> */
    use HasFactory;

    use HasJsonAttributes;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'coordinates',
        'points',
        'json_attributes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'coordinates' => Geometry::class,
        'points' => AsArrayObject::class,
        'json_attributes' => AsArrayObject::class,
    ];

    public function areable(): MorphTo
    {
        return $this->morphTo();
    }
}
