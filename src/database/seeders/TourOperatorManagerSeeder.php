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
        $manager = User::query()->where('email', 'contributor@example.com')->first();

        $operatorFirst = TourOperator::query()->first();
        $operatorFirst->managers()->attach([$manager->getKey()]);

        /** @var TourOperator[] $operators */
        $operators = TourOperator::query()->offset(1)->get();
        $users = User::query()->limit(5)->get();

        foreach ($operators as $operator) {
            $operator->managers()->attach(
                $users->random(rand(1, 5))->pluck('id')
            );
        }
    }
}
