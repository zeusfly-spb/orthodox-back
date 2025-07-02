<?php

declare(strict_types=1);

namespace App\Models\Geo;

use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * App\Models\Geo\GeoLocation
 *
 * @property int $id
 * @property int $locatable_id
 * @property string $locatable_type
 * @property Point $coordinates
 */
class GeoLocation extends Model
{
    /** @use HasFactory<\Database\Factories\Geo\GeoLocationFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'locatable_id',
        'locatable_type',
        'coordinates',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'coordinates' => Point::class,
    ];

    public function locatable(): MorphTo
    {
        return $this->morphTo();
    }
}
