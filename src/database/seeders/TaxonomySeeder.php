<?php

declare(strict_types=1);

namespace Database\Seeders;

use Aliziodev\LaravelTaxonomy\Enums\TaxonomyType;
use Aliziodev\LaravelTaxonomy\Facades\Taxonomy;
use App\Enums\EntityTypes;
use Illuminate\Database\Seeder;

class TaxonomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categories
        $entityCategory = Taxonomy::create([
            'name' => 'Объекты инфраструктуры',
            'slug' => 'entities',
            'type' => TaxonomyType::Category->value,
        ]);

        foreach (EntityTypes::toArray() as $slug => $name) {
            Taxonomy::create([
                'name' => $name,
                'slug' => $slug,
                'type' => TaxonomyType::Category->value,
                'parent_id' => $entityCategory->id,
            ]);
        }
        //
    }
}
