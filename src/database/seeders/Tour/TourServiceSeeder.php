<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Enums\TourServiceTypes;
use App\Models\Tour\Tour;
use App\Models\Tour\TourService;
use Illuminate\Database\Seeder;

class TourServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = $tours = Tour::query()->withoutGlobalScopes()->get();

        foreach ($tours as $tour) {
            TourService::factory()->create([
                'tour_id' => $tour->id,
                'title' => 'Тур / 1 Взрослый  / Одноместный',
                'description' => 'Одноместная стоимость тура',
                'type' => TourServiceTypes::TOUR_SERVICE_BASIC_TYPE,
                'price' => 7500000, // in cents
                'is_active' => true,
            ]);

            TourService::factory()->create([
                'tour_id' => $tour->id,
                'title' => 'Тур / 2 Взрослых  / Двухместный',
                'description' => 'Двухместная стоимость тура',
                'type' => TourServiceTypes::TOUR_SERVICE_BASIC_TYPE,
                'price' => 15000000, // in cents
                'is_active' => true,
            ]);

            TourService::factory()->create([
                'tour_id' => $tour->id,
                'title' => 'Трансфер из аэропорта',
                'description' => 'Комфортабельный трансфер из аэропорта до места проживания',
                'price' => 150000, // in cents
                'is_active' => true,
            ]);

            TourService::factory()->create([
                'tour_id' => $tour->id,
                'title' => 'Страховка',
                'description' => 'Медицинская страховка на время тура',
                'price' => 50000, // in cents
                'is_active' => true,
            ]);
        }

        // TourService::factory(5)->create();
    }
}
