<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\TourType;
use Illuminate\Database\Seeder;

class TourTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = [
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

        foreach ($values as $value) {
            TourType::query()->create(['title' => $value]);
        }
    }
}
