<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Entity;
use App\Models\Scopes\CurrentTourOperatorScope;
use App\Models\TourOperator;
use App\Traits\HasGallery;
use App\Traits\HasJsonAttributes;
use App\Traits\HasOwner;
use App\Traits\HasTags;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[ScopedBy([CurrentTourOperatorScope::class])]
class Tour extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasOwner;
    use HasTags;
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

    public function tour_type(): BelongsTo
    {
        return $this->belongsTo(TourType::class)->where('is_active', true);
    }

    public function tour_transport(): BelongsTo
    {
        return $this->belongsTo(TourTransport::class)->where('is_active', true);
    }

    public function tour_status(): BelongsTo
    {
        return $this->belongsTo(TourStatus::class)->where('is_active', true);
    }

    public function tour_category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class)->where('is_active', true);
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
