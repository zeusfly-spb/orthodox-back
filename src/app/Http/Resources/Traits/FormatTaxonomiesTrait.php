<?php

declare(strict_types=1);

namespace App\Http\Resources\Traits;

use App\Enums\TaxonomyTypes;
use App\Http\Resources\TaxonomyResource;

trait FormatTaxonomiesTrait
{
    public function formatTaxonomies(): array
    {
        foreach ($this->whenLoaded('taxonomies') ?? [] as $item) {
            if (! empty($item['type'])) {
                if ($item['type'] === TaxonomyTypes::TAG->value) {
                    $formattedTaxonomies[$item['type']][] = new TaxonomyResource($item);
                } else {
                    $formattedTaxonomies[$item['type']] = new TaxonomyResource($item);
                }
            }
        }

        return $formattedTaxonomies ?? [];
    }
}
