<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\TaxonomyData;
use App\Models\ReferenceTaxonomy;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TaxonomyMassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operators = TourOperator::query()->get();

        foreach ($operators as $operator) {
            $parentTaxonomies = $this->createParentTaxonomies($operator);
            $this->createChildrenTaxonomies($operator, $parentTaxonomies);
        }
    }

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

        $parentDataToInsert = [];

        foreach ($parentTypes as $type) {
            $parentData = TaxonomyData::{"{$type}_PARENT"}->getData();

            $parentDataToInsert[] = [
                'name' => $parentData['title'],
                'title' => $parentData['title'],
                'slug' => $parentData['slug'],
                'type' => $parentData['type'],
                'tour_operator_id' => $operator->getKey(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (! empty($parentDataToInsert)) {
            DB::table('taxonomies')->insert($parentDataToInsert);
        }

        $createdParents = ReferenceTaxonomy::query()
            ->whereNull('parent_id')
            ->where('tour_operator_id', $operator->getKey())
            ->get()
            ->keyBy('slug');

        foreach ($parentTypes as $type) {
            $parentData = TaxonomyData::{"{$type}_PARENT"}->getData();
            $parentTaxonomies[$type] = $createdParents[$parentData['slug']];
        }

        return $parentTaxonomies;
    }

    protected function createChildrenTaxonomies(TourOperator $operator, array $parentTaxonomies): void
    {
        $childrenDataToInsert = [];
        $now = now();

        foreach ($parentTaxonomies as $type => $parentTaxonomy) {
            $children = TaxonomyData::{"{$type}_CHILDREN"}->getData();
            $parentData = TaxonomyData::{"{$type}_PARENT"}->getData();

            $sortOrder = 0;
            foreach ($children as $item) {
                $title = ! empty($item['title']) ? ucfirst($item['title']) : ucfirst($item);
                $slug = ! empty($item['slug']) ? $item['slug'] : Str::slug($title);

                $childrenDataToInsert[] = [
                    'name' => $title,
                    'title' => $title,
                    'slug' => $slug,
                    'type' => $parentData['type'],
                    'parent_id' => $parentTaxonomy->id,
                    'tour_operator_id' => $operator->getKey(),
                    'description' => is_array($item) ? ($item['description'] ?? null) : null,
                    'sort_order' => $sortOrder++,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($childrenDataToInsert)) {
            // Разбиваем на случай ограничений MySQL
            foreach (array_chunk($childrenDataToInsert, 100) as $chunk) {
                DB::table('taxonomies')->insert($chunk);
            }
        }
    }
}
