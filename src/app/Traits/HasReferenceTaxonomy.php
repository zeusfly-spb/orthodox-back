<?php

declare(strict_types=1);

namespace App\Traits;

use Aliziodev\LaravelTaxonomy\Enums\TaxonomyType;
use Aliziodev\LaravelTaxonomy\Traits\HasTaxonomy;
use App\Models\ReferenceTaxonomy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasReferenceTaxonomy
{
    use HasTaxonomy;

    /**
     * Get all taxonomies for this model.
     *
     * @param  string  $name  The name of the relationship (default: 'taxonomable')
     * @return MorphToMany<\Aliziodev\LaravelTaxonomy\Models\Taxonomy, $this> The taxonomy relationship
     */
    public function taxonomies(string $name = 'taxonomable'): MorphToMany
    {
        return $this->morphToMany(
            ReferenceTaxonomy::class,
            $name,
            config('taxonomy.table_names.taxonomables', 'taxonomables'),
            $name.'_id',
            'taxonomy_id'
        );
    }

    /**
     * Get all taxonomies of a specific type for this model.
     *
     * @param  string|TaxonomyType  $type  The taxonomy type
     * @param  string  $name  The name of the relationship (default: 'taxonomable')
     * @return Collection<int, \Aliziodev\LaravelTaxonomy\Models\Taxonomy> Collection of taxonomies
     */
    public function taxonomiesOfType(string|TaxonomyType $type, string $name = 'taxonomable'): Collection
    {
        $typeValue = $type instanceof TaxonomyType ? $type->value : $type;

        return $this->taxonomies($name)->where('type', $typeValue)->get();
    }
}
