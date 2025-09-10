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
use App\Traits\HasPriceAttribute;
use App\Traits\HasReferenceTaxonomy;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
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
 * @property mixed $notes
 * @property-read static|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection|static[] $children
 *
 * @method static \Illuminate\Database\Eloquent\Builder|static instances()
 * @method static \Illuminate\Database\Eloquent\Builder|static templates()
 * @method static \Illuminate\Database\Eloquent\Builder|static withCustomersCount()
 */
#[ScopedBy([BelongsToTourOperatorScope::class])]
class Tour extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasNotes;
    use HasPriceAttribute;
    use HasReferenceTaxonomy;
    use HasUploads;
    use HasUuid;

    public const string TEMPLATE_KEY = 'template_id';

    public const array RELATIONS = [
        'parent',
        'taxonomies',
        'services.entity',
        'days.images',
        'points.entity.geoLocation',
        'bookings.customers',
        'notes',
        'images',
        'uploads',
    ];

    public const array REQUEST_EXCEPTS = [
        'parent',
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
        'date_start',
        'date_end',
        'date',
        'time',
        'day_count',
        'night_count',
        'travel_time',
        'country',
        'city',
        'difficulty',
        'comfort',
        'options',
        'json_attributes',
        'is_active',
        'is_template', // helper flag
        'template_id', // static::TEMPLATE_KEY
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        //
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, static::TEMPLATE_KEY);
    }

    public function children(): HasMany
    {
        return $this->hasMany(static::class, static::TEMPLATE_KEY);
    }

    /**
     * Tour templates
     */
    public function scopeTemplates(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->whereNull(static::TEMPLATE_KEY)
            ->where('is_template', true));
    }

    /**
     * Tour instances
     */
    public function scopeInstances(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q
            // ->whereNotNull(static::TEMPLATE_KEY)
            ->where('is_template', false));
    }

    public function isTemplate(): bool
    {
        return $this->{static::TEMPLATE_KEY} === null && $this->is_template === true;
    }

    public function getInheritedAttribute($attribute): mixed
    {
        if (! in_array($attribute, $this->getAttributes())) {
            return $this->{$attribute};
        }

        if (! empty($this->{$attribute}) || $this->isTemplate()) {
            return $this->{$attribute};
        }

        if (! $this->parent || $this->parent->id === $this->id) {
            return null;
        }

        return $this->parent?->getInheritedAttribute($attribute);
    }

    public function getAllInheritedAttributes(): array
    {
        $attributes = $this->getAttributesWithPrice();

        if ($this->relationLoaded('parent') && $this->parent && $this->parent->id !== $this->id) {
            return array_merge(
                $this->parent->getAttributesWithPrice(),
                array_filter($attributes, fn ($value): bool => ! empty($value))
            );
        }

        return $attributes;
    }

    public function getInheritedRelation($relation)
    {
        $value = $this->{$relation};

        if ($value->isNotEmpty()) {
            return $value;
        }

        return $this->parent?->getInheritedRelation($relation) ?? collect();
    }

    public function getAllInheritedRelations(): array
    {
        $relations = [];

        foreach ($this->relations as $relation => $value) {
            if ($relation === 'parent') {
                continue;
            }

            if ($value->isNotEmpty()) {
                $relations[$relation] = $value;
            }
        }

        if ($this->relationLoaded('parent') && $this->parent && $this->parent->id !== $this->id) {
            $parentRelations = $this->parent->getAllInheritedRelations();

            foreach ($parentRelations as $relation => $value) {
                if (! array_key_exists($relation, $relations)) {
                    $relations[$relation] = $value;
                }
            }
        }

        return $relations;
    }

    /**
     * Tour Operator
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(TourService::class)->orderBy('type');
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

    public function scopeWithCustomersCount(Builder $query): Builder
    {
        return $query->addSelect([
            'customers_count' => fn ($q) => $q->select(DB::raw('count(distinct booking_customer.customer_id)'))
                ->from('bookings')
                ->join('booking_customer', 'bookings.id', '=', 'booking_customer.booking_id')
                ->whereColumn('bookings.tour_id', 'tours.id'),
        ]);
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

    //    /**
    //     * Get the count of customers for the tour.
    //     */
    //    protected function customersCount(): Attribute
    //    {
    //        return Attribute::make(
    //            get: function ($value, array $attributes) {
    //                if (array_key_exists('customers_count', $attributes)) {
    //                    return (int) $attributes['customers_count'];
    //                }
    //
    //                return $this->bookings()
    //                    ->join('booking_customer', 'bookings.id', '=', 'booking_customer.booking_id')
    //                    ->distinct('booking_customer.customer_id')
    //                    ->count('booking_customer.customer_id');
    //            },
    //        );
    //    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_template' => 'boolean',
            'json_attributes' => AsArrayObject::class,
        ];
    }
}
