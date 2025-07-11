<?php

declare(strict_types=1);

namespace App\Models\Tour;

use Aliziodev\LaravelTaxonomy\Traits\HasTaxonomy;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Entity\Entity;
use App\Models\ReferenceTaxonomy;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use App\Traits\HasGallery;
use App\Traits\HasJsonAttributes;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

#[ScopedBy([BelongsToTourOperatorScope::class])]
class Tour extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasTaxonomy;
    use HasUploads;
    use HasUuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'route',
        'description',
        'duration',
        'price',
        'seats',
        'tour_type_id',
        'tour_transport_id',
        'tour_category_id',
        'tour_status_id',
        'json_attributes',
        'is_active',
    ];

    /**
     * Tour Operator
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(TourService::class);
    }

    public function dates(): HasMany
    {
        return $this->hasMany(TourDate::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(TourDay::class);
    }

    public function points(): HasMany
    {
        return $this->hasMany(TourPoint::class);
    }

    public function entities(): HasManyThrough
    {
        return $this->hasManyThrough(Entity::class, TourPoint::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function customers(): HasManyThrough
    {
        return $this->hasManyThrough(
            Customer::class,
            Booking::class,
            'tour_id',
            'id',
            'id',
            'customer_id',
        );
    }

    public function tourType(): MorphToMany // : BelongsTo
    {
        // return $this->belongsTo(TourType::class);
        return $this->morphToMany(
            ReferenceTaxonomy::class,
            'taxonomable',
            config('taxonomy.table_names.taxonomables', 'taxonomables'),
            'taxonomable_id',
            'taxonomy_id',
        )->where('type', __FUNCTION__)->where('taxonomable_type', static::class);
    }

    public function tourTransport(): BelongsTo
    {
        return $this->belongsTo(TourTransport::class);
    }

    public function tourStatus(): BelongsTo
    {
        return $this->belongsTo(TourStatus::class);
    }

    public function tourCategory(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class);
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
