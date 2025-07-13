<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CounterParty;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class CounterPartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collection = TourOperator::query()->limit(3)->get();

        $counter = 1;
        foreach ($collection as $item) {
            for ($i = 1; $i <= 30; $i++) {
                $counterParty = CounterParty::factory()->create([
                    'name' => 'Контр-Агент '.mb_str_pad("$counter", 3, '0', STR_PAD_LEFT),
                    'email' => fake()->email(),
                    'phone' => fake()->phoneNumber(),
                    'is_active' => true,
                    'tour_operator_id' => $item->getKey(),
                ]);

                $counter++;
            }
        }
    }
}
