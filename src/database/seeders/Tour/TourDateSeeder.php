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
                'datetime' => now()->addDays(7)->toDateTimeString(),
                'date' => now()->addDays(7)->format('Y-m-d'),
                'time' => now()->addDays(7)->format('H:i:s'),
                'seats' => 20,
            ]);

            TourDate::factory()->create([
                'tour_id' => $tour->getKey(),
                'datetime' => now()->addDays(14)->toDateTimeString(),
                'date' => now()->addDays(14)->format('Y-m-d'),
                'time' => now()->addDays(14)->format('H:i:s'),
                'seats' => 15,
            ]);

            TourDate::factory()->create([
                'tour_id' => $tour->getKey(),
                'datetime' => now()->addDays(21)->toDateTimeString(),
                'date' => now()->addDays(21)->format('Y-m-d'),
                'time' => now()->addDays(21)->format('H:i:s'),
                'seats' => 25,
            ]);
        }

        // TourDate::factory(10)->create();
    }
}
