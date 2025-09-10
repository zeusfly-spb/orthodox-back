<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Traits\HasJsonAttributes;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\TourDate
 *
 * @property int $tour_id
 * @property string $title
 * @property string $date
 * @property ?int $seats
 */
class TourDate extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourDateFactory> */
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
        'date',
        'time',
        'datetime',
        'seats',
        'title',
        'description',
        'json_attributes',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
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
