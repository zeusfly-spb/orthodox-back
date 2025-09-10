<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Entity\Entity;
use App\Traits\HasJsonAttributes;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourEntity extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourEntityFactory> */
    use HasFactory;

    use HasJsonAttributes;

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'json_attributes',
        'order_column',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        'entity',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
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
