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
     * @throws MissingSlugException
     * @throws DuplicateSlugException
     */
    public static function addTaxonomyCategory(array $attributes): Taxonomy
    {
        $attributes['name'] ??= $attributes['title'];

        $attributes['type'] = TaxonomyType::Category->value;

        return parent::createOrUpdate($attributes);
    }

    /**
     * @throws DuplicateSlugException
     * @throws MissingSlugException
     */
    public static function addTaxonomyTag(array $attributes): Taxonomy
    {
        $attributes['name'] ??= $attributes['title'];

        $attributes['type'] = TaxonomyType::Tag->value;

        return parent::createOrUpdate($attributes);
    }

    /**
     * @throws MissingSlugException
     * @throws DuplicateSlugException
     */
    public static function addTaxonomy(array $attributes): Taxonomy
    {
        $attributes['name'] ??= $attributes['title'];

        $attributes['type'] ??= TaxonomyType::Category->value;

        return parent::createOrUpdate($attributes);
    }

    /**
     * Tour Operator
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }
}
