<?php

declare(strict_types=1);

namespace App\Http\Resources\Traits;

use App\Enums\TaxonomyTypes;
use App\Http\Resources\TaxonomyResource;
use Illuminate\Support\Str;

trait FormatTaxonomiesTrait
{
    public function formatTaxonomies(): array
    {
        $formattedTaxonomies = [
            Str::plural(TaxonomyTypes::TAG->value) => [],
        ];

        foreach ($this->whenLoaded('taxonomies') ?? [] as $item) {
            if (! empty($item['type'])) {
                if ($item['type'] === TaxonomyTypes::TAG->value) {
                    $formattedTaxonomies[Str::plural(TaxonomyTypes::TAG->value)][] = new TaxonomyResource($item);
                } else {
                    $formattedTaxonomies[$item['type']] = new TaxonomyResource($item);
                }
            }
        }

        return $formattedTaxonomies ?? [];
    }
}
