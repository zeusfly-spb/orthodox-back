<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::query()->create(['title' => 'Метрополия', 'slug' => 'metropolitanate']);
        Category::query()->create(['title' => 'Епархия', 'slug' => 'diocese']);
        Category::query()->create(['title' => 'Монастырь', 'slug' => 'monastery']);
        Category::query()->create(['title' => 'Храм', 'slug' => 'church']);
        Category::query()->create(['title' => 'Святыня', 'slug' => 'shrine']);
        Category::query()->create(['title' => 'Объект размещения', 'slug' => 'accommodation']);
        Category::query()->create(['title' => 'Пункт питания', 'slug' => 'meal']);
        Category::query()->create(['title' => 'Транспортная компания', 'slug' => 'transport']);
        Category::query()->create(['title' => 'Гид и экскурсовод', 'slug' => 'guide']);
    }
}
