<?php

declare(strict_types=1);

namespace App\Models;

use Aliziodev\LaravelTaxonomy\Enums\TaxonomyType;
use Aliziodev\LaravelTaxonomy\Exceptions\DuplicateSlugException;
use Aliziodev\LaravelTaxonomy\Exceptions\MissingSlugException;
use Aliziodev\LaravelTaxonomy\Models\Taxonomy;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use App\Traits\HasTourOperator;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[ScopedBy([BelongsToTourOperatorScope::class])]
class ReferenceTaxonomy extends Taxonomy
{
    use HasTourOperator;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'title',
        'slug',
        'type',
        'description',
        'parent_id',
        'sort_order',
        'lft',
        'rgt',
        'depth',
        'meta',
        'tour_operator_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'meta' => AsArrayObject::class,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        // 'pivot',
    ];

    /**
     * @throws MissingSlugException|DuplicateSlugException
     */
    public static function addTaxonomyCategory(array $attributes): static
    {
        $attributes['name'] ??= $attributes['title'];
        $attributes['type'] = TaxonomyType::Category->value;

        return static::createOrUpdate($attributes);
    }

    /**
     * @throws DuplicateSlugException|MissingSlugException
     */
    public static function addTaxonomyTag(array $attributes): static
    {
        $attributes['name'] ??= $attributes['title'];
        $attributes['type'] = TaxonomyType::Tag->value;

        return static::createOrUpdate($attributes);
    }

    /**
     * @throws MissingSlugException|DuplicateSlugException
     */
    public static function addTaxonomy(array $attributes): static
    {
        $attributes['name'] ??= $attributes['title'];
        $attributes['type'] ??= TaxonomyType::Category->value;

        return static::createOrUpdate($attributes);
    }

    /**
     * Create a new taxonomy or update if it already exists.
     *
     * @param  array  $attributes  The attributes for the taxonomy
     * @return self The created or updated taxonomy
     *
     * @throws MissingSlugException If slug generation is disabled and no slug is provided
     * @throws DuplicateSlugException If a custom slug is provided but already exists
     */
    public static function createOrUpdate(array $attributes): static
    {
        // Check if slug is required but not provided
        if (! config('taxonomy.slugs.generate', true) && ! isset($attributes['slug'])) {
            throw new MissingSlugException;
        }

        $tourOperatorId = $attributes['tour_operator_id'] ?? null;

        // Use the provided slug or generate a base slug (without uniqueness check)
        $slug = $attributes['slug'] ?? Str::slug($attributes['name']);

        // First try to find by slug, type and operator
        $query = static::where('slug', $slug)
            ->where('type', $attributes['type']);

        if ($tourOperatorId) {
            $query->where('tour_operator_id', $tourOperatorId);
        } else {
            $query->whereNull('tour_operator_id');
        }

        $taxonomy = $query->first();

        if ($taxonomy) {
            // Update existing taxonomy
            $taxonomy->update($attributes);
        } else {
            // If a custom slug is provided, check if it's unique within the same type and operator
            if (isset($attributes['slug']) && static::slugExists($attributes['slug'], $attributes['type'], $tourOperatorId)) {
                throw new DuplicateSlugException($attributes['slug'], $attributes['type']);
            }

            // If not found, ensure the slug is unique before creating
            if (! isset($attributes['slug']) && config('taxonomy.slugs.generate', true)) {
                $attributes['slug'] = static::generateUniqueSlug($attributes['name'], $attributes['type'], $tourOperatorId);
            }

            $taxonomy = static::create($attributes);
        }

        return $taxonomy;
    }

    /**
     * Check if a slug exists within a specific type and operator.
     *
     * @param  string  $slug  The slug to check
     * @param  string|TaxonomyType  $type  The taxonomy type to check within
     * @param  int|null  $tourOperatorId  The tour operator ID to check within
     * @param  int|null  $excludeId  ID to exclude from the check (useful for updates)
     * @return bool True if the slug exists, false otherwise
     */
    public static function slugExists(string $slug, string|TaxonomyType $type, ?int $tourOperatorId = null, ?int $excludeId = null): bool
    {
        $typeValue = $type instanceof TaxonomyType ? $type->value : $type;

        return static::query()
            ->where('slug', $slug)
            ->where('type', $typeValue)
            ->where('tour_operator_id', $tourOperatorId)
            ->when($excludeId, fn ($query) => $query->where('id', '!=', $excludeId))
            ->exists();
    }

    /**
     * Tour Operator
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $taxonomy): void {
            // Check if slug is required but not provided
            if (! config('taxonomy.slugs.generate', true) && empty($taxonomy->slug)) {
                throw new MissingSlugException;
            }

            // Generate slug if enabled in config and not provided
            if (config('taxonomy.slugs.generate', true) && empty($taxonomy->slug)) {
                $taxonomy->slug = static::generateUniqueSlug($taxonomy->name, $taxonomy->type, $taxonomy->tour_operator_id);
            }

            // If slug is provided, check if it's unique within the same type and operator
            if (! empty($taxonomy->slug) && static::slugExists($taxonomy->slug, $taxonomy->type, $taxonomy->tour_operator_id)) {
                throw new DuplicateSlugException($taxonomy->slug, $taxonomy->type);
            }
        });

        static::updating(function (self $taxonomy): void {
            // If slug is being changed manually, check if it's unique within the same type and operator
            if ($taxonomy->isDirty('slug') && ! empty($taxonomy->slug) && static::slugExists($taxonomy->slug, $taxonomy->type, $taxonomy->tour_operator_id, $taxonomy->id)) {
                throw new DuplicateSlugException($taxonomy->slug, $taxonomy->type);
            }

            // Regenerate slug on update if enabled in config
            if (config('taxonomy.slugs.regenerate_on_update', false) && $taxonomy->isDirty('name')) {
                $taxonomy->slug = static::generateUniqueSlug($taxonomy->name, $taxonomy->type, $taxonomy->tour_operator_id, $taxonomy->id);
            }
        });
    }

    /**
     * Generate a unique slug for a taxonomy within its type and operator scope.
     *
     * @param  string  $name  The name to generate the slug from
     * @param  string|TaxonomyType  $type  The taxonomy type
     * @param  int|null  $tourOperatorId  The tour operator ID
     * @param  int|null  $excludeId  ID to exclude from the uniqueness check (useful for updates)
     * @return string The unique slug
     */
    protected static function generateUniqueSlug(string $name, string|TaxonomyType $type, ?int $tourOperatorId = null, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        // Check if the slug already exists within the same type and operator
        while (static::slugExists($slug, $type, $tourOperatorId, $excludeId)) {
            // If it exists, append a counter and try again
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }
}
