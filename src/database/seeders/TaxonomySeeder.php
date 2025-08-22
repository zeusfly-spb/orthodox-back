<?php

declare(strict_types=1);

namespace Database\Seeders;

use Aliziodev\LaravelTaxonomy\Exceptions\DuplicateSlugException;
use Aliziodev\LaravelTaxonomy\Exceptions\MissingSlugException;
use App\Enums\TaxonomyData;
use App\Models\ReferenceTaxonomy;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class TaxonomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = TourOperator::query()->first();

        $parentTaxonomies = $this->createParentTaxonomies($operator);

        $this->createChildrenTaxonomies($operator, $parentTaxonomies);
    }

    /**
     * @throws DuplicateSlugException|MissingSlugException
     */
    protected function createParentTaxonomies(TourOperator $operator): array
    {
        $parentTaxonomies = [];

        $parentTypes = [
            'TOUR_TYPE',
            'TOUR_CATEGORY',
            'TOUR_TRANSPORT',
            'TOUR_STATUS',
            'ENTITY_TYPE',
            // 'BOOKING_STATUS',
            // 'PAYMENT_STATUS',
        ];

        foreach ($parentTypes as $type) {
            $parentData = TaxonomyData::{"{$type}_PARENT"}->getData();
            $parentTaxonomies[$type] = ReferenceTaxonomy::addTaxonomy(
                array_merge($parentData, ['tour_operator_id' => $operator->getKey()])
            );
        }

        return $parentTaxonomies;
    }

    /**
     * @throws MissingSlugException|DuplicateSlugException
     */
    protected function createChildrenTaxonomies(TourOperator $operator, array $parentTaxonomies): void
    {
        foreach ($parentTaxonomies as $type => $parentTaxonomy) {
            $children = TaxonomyData::{"{$type}_CHILDREN"}->getData();
            $parentData = TaxonomyData::{"{$type}_PARENT"}->getData();

            foreach ($children as $item) {
                $childData = [
                    'type' => $parentData['type'],
                    'parent_id' => $parentTaxonomy->id,
                    'tour_operator_id' => $operator->getKey(),
                    'title' => ! empty($item['title']) ? ucfirst($item['title']) : ucfirst($item),
                ];

                if (! empty($item['slug'])) {
                    $childData['slug'] = $item['slug'];
                }

                ReferenceTaxonomy::addTaxonomy($childData);
            }
        }
    }
}
