<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EntityChildrenTypes;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityType;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class EntitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $polygonArr = [
            [56.3285, 44.0015], [56.3285, 44.0025],
            [56.3275, 44.0025], [56.3275, 44.0015],
            [56.3285, 44.0015],
        ];

        $operator = TourOperator::query()->first();

        $dbEntityTypes = EntityType::query()->get()->pluck('id', 'slug')->toArray();

        $category = \Aliziodev\LaravelTaxonomy\Facades\Taxonomy::findBySlug('entities', 'entityType');
        $children = $category?->getChildren()->pluck('id', 'slug')->toArray();

        $entity = Entity::factory()->create([
            'title' => 'Гостиница "Волга"',
            // 'entity_type_id' => $dbEntityTypes[EntityChildrenTypes::ACCOMMODATION->value],
            'email' => 'hotel-volga@example.com',
            'phone' => '+79991234567',
            'seats' => 100,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity->storeGeoLocation(54.626774, 39.71281);
        $entity->storeGeoArea($polygonArr);
        $entity->legalRequisite()->create([
            'title' => $entity->title,
            'legal_name' => $entity->title,
            'email' => $entity->email,
            'phone' => $entity->phone,
            'real_address' => 'г Рязань, ул МОГЭС, д 13',
        ]);
        $entity->attachTaxonomies([
            $children[EntityChildrenTypes::ACCOMMODATION->value],
        ]);

        $entity2 = Entity::factory()->create([
            'title' => 'Ресторан "Русская кухня"',
            // 'entity_type_id' => $dbEntityTypes[EntityChildrenTypes::MEAL->value],
            'email' => 'ruskuhnya@example.com',
            'phone' => '+79997654321',
            'seats' => 50,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity2->storeGeoLocation(55.755623, 37.618084);
        $entity2->legalRequisite()->create([
            'title' => $entity2->title,
            'legal_name' => $entity2->title,
            'email' => $entity2->email,
            'phone' => $entity2->phone,
            'real_address' => 'г Москва, проезд Воскресенские Ворота, д 1А',
        ]);
        $entity2->attachTaxonomies([
            $children[EntityChildrenTypes::MEAL->value],
        ]);

        $entity3 = Entity::factory()->create([
            'title' => 'Музей истории',
            // 'entity_type_id' => $dbEntityTypes[EntityChildrenTypes::GUIDE->value],
            'email' => 'museum-history@example.com',
            'phone' => '+79994567890',
            'seats' => 30,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity3->storeGeoLocation(56.838853, 60.597052);
        $entity3->legalRequisite()->create([
            'title' => $entity3->title,
            'legal_name' => $entity3->title,
            'email' => $entity3->email,
            'phone' => $entity3->phone,
            'real_address' => 'г Екатеринбург, ул Володарского, д 2',
        ]);
        $entity3->attachTaxonomies([
            $children[EntityChildrenTypes::GUIDE->value],
        ]);

        $entity4 = Entity::factory()->create([
            'title' => 'Псково-Печерский монастырь',
            // 'entity_type_id' => $dbEntityTypes[EntityChildrenTypes::MONASTERY->value],
            'email' => 'monastery@example.com',
            'phone' => '+79994500247',
            'seats' => 30,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity4->storeGeoLocation(57.8099693034349, 27.6149844301401);
        $entity4->legalRequisite()->create([
            'title' => $entity4->title,
            'legal_name' => $entity4->title,
            'email' => $entity4->email,
            'phone' => $entity4->phone,
            'real_address' => 'Псковская обл, г Печоры, ул Международная, д 5',
        ]);
        $entity4->attachTaxonomies([
            $children[EntityChildrenTypes::MONASTERY->value],
        ]);

        // Entity::factory(5)->create();
    }
}
