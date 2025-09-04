<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Entity\Entity;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use App\Traits\HasGallery;
use App\Traits\HasJsonAttributes;
use App\Traits\HasNotes;
use App\Traits\HasReferenceTaxonomy;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\DB;

/**
 * @property mixed $pointsRelation
 */
#[ScopedBy([BelongsToTourOperatorScope::class])]
class Tour extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasNotes;
    use HasReferenceTaxonomy;
    use HasUploads;
    use HasUuid;

    public const array RELATIONS = [
        'taxonomies',
        'services.entity',
        'days.images',
        'dates.tour',
        'points.entity.geoLocation',
        'bookings.customers',
        'notes',
        'images',
        'uploads',
    ];

    public const array REQUEST_EXCEPTS = [
        'dates',
        'days',
        'points',
        'services',
        'notes',
        'parameters',
        'tags',
    ];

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
        'date',
        'time',
        'day_count',
        'night_count',
        'difficulty',
        'comfort',
        'tour_type_id',
        'tour_transport_id',
        'tour_category_id',
        'tour_status_id',
        'json_attributes',
        'is_active',
        'is_hidden',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        //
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
        return $this->pointsRelation()
            ->where(fn ($q) => $q
                ->whereHas('entity')
                ->orWhereHas('geoLocation')
            );
    }

    public function pointsRelation(): HasMany
    {
        return $this->hasMany(TourPoint::class);
    }

    public function entities(): HasManyThrough
    {
        return $this->hasManyThrough(
            Entity::class,
            TourPoint::class,
            'tour_id',
            'id',
            'id',
            'entity_id',
        );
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
            'id',
        );
    }

    public function totalCustomersCount(): int
    {
        return DB::table('booking_customer')
            ->join('bookings', 'booking_customer.booking_id', '=', 'bookings.id')
            ->where('bookings.tour_id', $this->getAttribute('id'))
            ->count();
    }

    public function tourType(): MorphToMany
    {
        return $this->taxonomiesByType(__FUNCTION__);
    }

    public function tourTransport(): MorphToMany
    {
        return $this->taxonomiesByType(__FUNCTION__);
    }

    public function tourStatus(): MorphToMany
    {
        return $this->taxonomiesByType(__FUNCTION__);
    }

    public function tourCategory(): MorphToMany
    {
        return $this->taxonomiesByType(__FUNCTION__);
    }

    /**
     * Get the count of customers for the tour.
     */
    protected function customersCount(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes) {
                if (array_key_exists('customers_count', $attributes)) {
                    return (int) $attributes['customers_count'];
                }

                return $this->bookings()
                    ->join('booking_customer', 'bookings.id', '=', 'booking_customer.booking_id')
                    ->distinct('booking_customer.customer_id')
                    ->count('booking_customer.customer_id');
            },
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_hidden' => 'boolean',
            'json_attributes' => AsArrayObject::class,
        ];
    }
}
