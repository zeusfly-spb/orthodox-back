<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Entity\Entity;
use App\Models\Tour\Tour;
use App\Models\Tour\TourPoint;
use Illuminate\Database\Seeder;

class TourPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collection = $tours = Tour::query()->withoutGlobalScopes()->get();
        $entities = Entity::query()->withoutGlobalScopes()->get()->shuffle();

        foreach ($collection as $item) {
            $usedEntityIds = [];

            for ($i = 1; $i <= 3; $i++) {
                $availableEntities = $entities->whereNotIn('id', $usedEntityIds);

                if ($availableEntities->isEmpty()) {
                    break;
                }

                $entity = $availableEntities->random();
                $usedEntityIds[] = $entity->id;

                TourPoint::query()->create([
                    'tour_id' => $item->id,
                    'entity_id' => $entity->id,
                    'time' => now()->setTime(10 + $i * 2, 0)->format('H:i'),
                    'order_column' => $i,
                ]);
            }
        }

        // TourPoint::factory(10)->create();
    }
}
