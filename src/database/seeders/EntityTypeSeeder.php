<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EntityChildrenTypes;
use App\Models\Entity\EntityType;
use Illuminate\Database\Seeder;

class EntityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = EntityChildrenTypes::toArray();

        foreach ($values as $key => $value) {
            EntityType::query()->create(['title' => $value, 'slug' => $key]);
        }
    }
}
