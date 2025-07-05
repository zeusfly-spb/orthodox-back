<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EntityTypes;
use App\Models\Entity;
use App\Models\EntityType;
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

        $dbEntityTypes = EntityType::query()->get()->pluck('id', 'slug')->toArray();

        $entity = Entity::factory()->create([
            'name' => 'Гостиница "Волга"',
            'entity_type_id' => $dbEntityTypes[EntityTypes::ACCOMMODATION->value],
            'email' => 'hotel-volga@example.com',
            'phone' => '+79991234567',
            'seats' => 100,
            'is_active' => true,
        ]);
        $entity->storeGeoLocation(56.3287, 44.0020);
        $entity->storeGeoArea($polygonArr);
        $entity->syncCategories([6]);

        $entity2 = Entity::factory()->create([
            'name' => 'Ресторан "Русская кухня"',
            'entity_type_id' => $dbEntityTypes[EntityTypes::MEAL->value],
            'email' => 'ruskuhnya@example.com',
            'phone' => '+79997654321',
            'seats' => 50,
            'is_active' => true,
        ]);
        $entity2->storeGeoLocation(56.3265, 44.0053);
        $entity2->syncCategories([7]);

        $entity3 = Entity::factory()->create([
            'name' => 'Музей истории',
            'entity_type_id' => $dbEntityTypes[EntityTypes::GUIDE->value],
            'email' => 'museum-history@example.com',
            'phone' => '+79994567890',
            'seats' => 30,
            'is_active' => true,
        ]);
        $entity3->storeGeoLocation(56.3241, 44.0012);
        $entity3->syncCategories([9]);

        Entity::factory(5)->create();
    }
}
