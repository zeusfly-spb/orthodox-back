<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\TourCategory;
use Illuminate\Database\Seeder;

class TourCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = [
            'Паломнический тур',
            'Туристический тур',
            'Экскурсия',
            'Мастер-класс',
            'Лекторий',
            'Деловая поездка',
            'Иные услуги',
        ];

        foreach ($values as $value) {
            TourCategory::query()->create(['title' => $value]);
        }
    }
}
