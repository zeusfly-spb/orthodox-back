<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Entity\Entity;
use App\Traits\HasGeoLocation;
use App\Traits\HasJsonAttributes;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPoint extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourPointFactory> */
    use HasFactory;

    use HasGeoLocation;
    use HasJsonAttributes;
    use HasUuid;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'title',
        'description',
        'address',
        'time',
        'date',
        'json_attributes',
        'order_column',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        'geoLocation',
    ];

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
