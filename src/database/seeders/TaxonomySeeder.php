<?php

declare(strict_types=1);

namespace Database\Seeders;

use Aliziodev\LaravelTaxonomy\Enums\TaxonomyType;
use App\Enums\EntityTypes;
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

        $entityCategory = ReferenceTaxonomy::addTaxonomy([
            'title' => 'Типы инфраструктуры',
            'slug' => 'entities',
            'type' => 'entityType',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach (EntityTypes::toArray() as $slug => $name) {
            ReferenceTaxonomy::addTaxonomy([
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

        $tourCategory = ReferenceTaxonomy::addTaxonomy([
            'title' => 'Категории туров',
            'slug' => 'tour-categories',
            'type' => 'tourCategory',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourCategories as $item) {
            ReferenceTaxonomy::addTaxonomy([
                'title' => ucfirst($item),
                'type' => 'tourCategory',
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

        $tourTypeCategory = ReferenceTaxonomy::addTaxonomy([
            'title' => 'Типы туров',
            'slug' => 'tour-types',
            'type' => 'tourType',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourTypes as $item) {
            ReferenceTaxonomy::addTaxonomy([
                'title' => ucfirst($item),
                'type' => 'tourType',
                'parent_id' => $tourTypeCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        $tourTransports = [
            'Пеший',
            'Автобус',
            'Электропоезд',
            'Поезд дальнего следования',
            'Авиа',
            'Комбинированный',
            'Водный транспорт',
        ];

        $tourTransportCategory = ReferenceTaxonomy::addTaxonomy([
            'title' => 'Транспорт туров',
            'slug' => 'tour-transports',
            'type' => 'tourTransport',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourTransports as $item) {
            ReferenceTaxonomy::addTaxonomy([
                'title' => ucfirst($item),
                'type' => 'tourTransport',
                'parent_id' => $tourTransportCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        $tourStatuses = [
            'Опубликовано',
            'Не опубликовано',
            'Базовый',
            'По заявке',
        ];

        $tourStatusCategory = ReferenceTaxonomy::addTaxonomy([
            'title' => 'Статусы туров',
            'slug' => 'tour-statuses',
            'type' => 'tourStatus',
            'tour_operator_id' => $operator->getKey(),
        ]);

        foreach ($tourStatuses as $item) {
            ReferenceTaxonomy::addTaxonomy([
                'title' => ucfirst($item),
                'type' => 'tourStatus',
                'parent_id' => $tourStatusCategory->id,
                'tour_operator_id' => $operator->getKey(),
            ]);
        }

        // Create tags
        ReferenceTaxonomy::addTaxonomyTag([
            'title' => 'Featured',
            'type' => TaxonomyType::Tag->value,
            'tour_operator_id' => $operator->getKey(),
        ]);

        ReferenceTaxonomy::addTaxonomyTag([
            'title' => 'Special',
            'type' => TaxonomyType::Tag->value,
            'tour_operator_id' => $operator->getKey(),
        ]);
    }
}
