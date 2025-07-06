<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Traits\HasGallery;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\TourDay
 *
 * @property ?string $title
 * @property string $description
 * @property ?string $date
 * @property ?int $order_column
 */
class TourDay extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourDayFactory> */
    use HasFactory;

    use HasGallery;
    use HasUuid;

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'json_attributes',
        'date',
        'order_column',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
