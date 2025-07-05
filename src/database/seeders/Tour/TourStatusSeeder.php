<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\TourStatus;
use Illuminate\Database\Seeder;

class TourStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = [
            'Опубликовано',
            'Не опубликовано',
            'Базовый',
            'По заявке',
        ];

        foreach ($values as $value) {
            TourStatus::query()->create(['title' => $value]);
        }
    }
}
