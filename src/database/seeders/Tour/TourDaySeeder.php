<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\Tour;
use App\Models\Tour\TourDay;
use Illuminate\Database\Seeder;

class TourDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = Tour::query()->withoutGlobalScopes()->get();

        foreach ($tours as $tour) {
            TourDay::factory()->create([
                'tour_id' => $tour->getKey(),
                'title' => 'День 1: Основная программа',
                'description' => 'Основная экскурсионная программа',
                'date' => now()->addDays(1)->format('Y-m-d'),
                'order_column' => 1,
            ]);

            if ($tour->duration > 1) {
                TourDay::factory()->create([
                    'tour_id' => $tour->getKey(),
                    'title' => 'День 2: Дополнительная программа',
                    'description' => 'Дополнительные экскурсии и мероприятия',
                    'date' => now()->addDays(2)->format('Y-m-d'),
                    'order_column' => 2,
                ]);
            }
        }

        // TourDay::factory(5)->create();
    }
}
