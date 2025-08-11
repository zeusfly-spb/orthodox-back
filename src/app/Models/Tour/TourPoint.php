<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Entity\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPoint extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourPointFactory> */
    use HasFactory;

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
        'title',
        'description',
        'time',
        'date',
        'json_attributes',
        'order_column',
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }
}
