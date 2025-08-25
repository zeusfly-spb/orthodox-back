<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\TaxonomyTypes;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTaxonomyTags
{
    public function tags(): MorphToMany
    {
        return $this->taxonomiesByType(TaxonomyTypes::TAG->value);
    }

    public function getTags(): Collection
    {
        return $this->taxonomiesOfType(TaxonomyTypes::TAG->value);
    }
}
