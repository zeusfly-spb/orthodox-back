<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EntityTypes;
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
            'entity_type_id' => $dbEntityTypes[EntityTypes::ACCOMMODATION->value],
            'taxonomy_id' => $children[EntityTypes::ACCOMMODATION->value],
            'email' => 'hotel-volga@example.com',
            'phone' => '+79991234567',
            'seats' => 100,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity->storeGeoLocation(56.3287, 44.0020);
        $entity->storeGeoArea($polygonArr);
        $entity->legalRequisite()->create([
            'title' => $entity->title,
            'legal_name' => $entity->title,
            'email' => $entity->email,
            'phone' => $entity->phone,
        ]);
        $entity->attachTaxonomies([
            $children[EntityTypes::ACCOMMODATION->value],
        ]);

        $entity2 = Entity::factory()->create([
            'title' => 'Ресторан "Русская кухня"',
            'entity_type_id' => $dbEntityTypes[EntityTypes::MEAL->value],
            'taxonomy_id' => $children[EntityTypes::MEAL->value],
            'email' => 'ruskuhnya@example.com',
            'phone' => '+79997654321',
            'seats' => 50,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity2->storeGeoLocation(56.3265, 44.0053);
        $entity2->legalRequisite()->create([
            'title' => $entity2->title,
            'legal_name' => $entity2->title,
            'email' => $entity2->email,
            'phone' => $entity2->phone,
        ]);
        $entity->attachTaxonomies([
            $children[EntityTypes::MEAL->value],
        ]);

        $entity3 = Entity::factory()->create([
            'title' => 'Музей истории',
            'entity_type_id' => $dbEntityTypes[EntityTypes::GUIDE->value],
            'taxonomy_id' => $children[EntityTypes::GUIDE->value],
            'email' => 'museum-history@example.com',
            'phone' => '+79994567890',
            'seats' => 30,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);
        $entity3->storeGeoLocation(56.3241, 44.0012);
        $entity3->legalRequisite()->create([
            'title' => $entity3->title,
            'legal_name' => $entity3->title,
            'email' => $entity3->email,
            'phone' => $entity3->phone,
        ]);
        $entity->attachTaxonomies([
            $children[EntityTypes::GUIDE->value],
        ]);

        Entity::factory(5)->create();
    }
}
