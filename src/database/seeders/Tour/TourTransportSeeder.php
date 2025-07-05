<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\TourTransport;
use Illuminate\Database\Seeder;

class TourTransportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $values = [
            'Пеший',
            'Автобус',
            'Электропоезд',
            'Поезд дальнего следования',
            'Авиа',
            'Комбинированный',
            'Водный транспорт',
        ];

        foreach ($values as $value) {
            TourTransport::query()->create(['title' => $value]);
        }
    }
}
