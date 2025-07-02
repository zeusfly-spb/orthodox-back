<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TourOperator;
use App\Models\User;
use Illuminate\Database\Seeder;

class TourOperatorManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $users = User::factory()->count(5)->create();
        $users = User::query()->limit(5)->get();
        $operators = TourOperator::all();

        // Создаем связи между ними
        foreach ($operators as $operator) {
            $operator->managers()->attach(
                $users->random(rand(1, 3))->pluck('id')
            );
        }
    }
}
