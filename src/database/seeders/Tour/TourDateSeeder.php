<?php

declare(strict_types=1);

namespace Database\Seeders\Tour;

use App\Models\Tour\Tour;
use App\Models\Tour\TourDate;
use Illuminate\Database\Seeder;

class TourDateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = $tours = Tour::query()->withoutGlobalScopes()->get();

        foreach ($tours as $tour) {
            TourDate::factory()->create([
                'tour_id' => $tour->getKey(),
                'date' => now()->addDays(7)->format('Y-m-d'),
                'seats' => 20,
            ]);

            TourDate::factory()->create([
                'tour_id' => $tour->getKey(),
                'date' => now()->addDays(14)->format('Y-m-d'),
                'seats' => 15,
            ]);

            TourDate::factory()->create([
                'tour_id' => $tour->getKey(),
                'date' => now()->addDays(21)->format('Y-m-d'),
                'seats' => 25,
            ]);
        }

        // TourDate::factory(10)->create();
    }
}
