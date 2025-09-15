<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Entity\Entity;
use App\Traits\HasJsonAttributes;
use App\Traits\HasPriceAttribute;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourService extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourServiceFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use HasPriceAttribute;
    use HasUuid;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
    //  */
    // protected $fillable = [
    //     'entity_id',
    //     'title',
    //     'description',
    //     'type',
    //     'json_attributes',
    //     'price',
    //     'order_column',
    //     'is_active',
    // ];
    protected $guarded = [];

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
