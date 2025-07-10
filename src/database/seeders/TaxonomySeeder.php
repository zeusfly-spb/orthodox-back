<?php

declare(strict_types=1);

namespace Database\Seeders;

use Aliziodev\LaravelTaxonomy\Enums\TaxonomyType;
use App\Enums\EntityTypes;
use App\Models\ReferenceTaxonomy;
use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Seeder;

#[ScopedBy([BelongsToTourOperatorScope::class])]
class TaxonomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = TourOperator::query()->first();

        $entityCategory = ReferenceTaxonomy::addTaxonomyCustom([
            'title' => 'Типы инфраструктуры',
            'slug' => 'entities',
            'type' => 'entityType',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach (EntityTypes::toArray() as $slug => $name) {
            ReferenceTaxonomy::addTaxonomyCustom([
                'title' => ucfirst($name),
                'slug' => $slug,
                'type' => 'entityType',
                'parent_id' => $entityCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        $tourCategories = [
            'Паломнический тур',
            'Туристический тур',
            'Экскурсия',
            'Мастер-класс',
            'Лекторий',
            'Деловая поездка',
            'Иные услуги',
        ];

        $tourCategory = ReferenceTaxonomy::addTaxonomyCategory([
            'title' => 'Категории туров',
            'slug' => 'tour-categories',
            'type' => TaxonomyType::Category->value,
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourCategories as $item) {
            ReferenceTaxonomy::addTaxonomyCategory([
                'title' => ucfirst($item),
                'type' => TaxonomyType::Category->value,
                'parent_id' => $tourCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        $tourTypes = [
            'Групповой',
            'Одна персона',
            'Сборный',
            'Периодический',
            'Регулярный',
            'Под запрос',
            'Россия',
            'За рубеж',
            'Однодневный',
            'Многодневный',
            'Есть ограничения',
            'Детский',
        ];

        $tourTypeCategory = ReferenceTaxonomy::addTaxonomyCategory([
            'title' => 'Типы туров',
            'slug' => 'tour-types',
            'type' => TaxonomyType::Category->value,
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourTypes as $item) {
            ReferenceTaxonomy::addTaxonomyCategory([
                'title' => ucfirst($item),
                'type' => TaxonomyType::Category->value,
                'parent_id' => $tourTypeCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        // Create tags
        $featured = ReferenceTaxonomy::addTaxonomyTag([
            'title' => 'Featured',
            'type' => TaxonomyType::Tag->value,
        ]);
    }
}
