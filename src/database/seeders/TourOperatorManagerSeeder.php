<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TourOperator\TourOperator;
use App\Models\User;
use Illuminate\Database\Seeder;

class TourOperatorManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tourAdmin = User::query()->where('email', 'tour-admin@example.com')->first();
        $tourManager = User::query()->where('email', 'tour-manager@example.com')->first();

        $tourOperator = TourOperator::query()->first();
        $tourOperator->managers()->attach([
            $tourAdmin->getKey(),
            $tourManager->getKey(),
        ]);

        /** @var TourOperator[] $operators */
        $operators = TourOperator::query()->get();
        $users = User::query()->offset(4)->limit(5)->get();

        foreach ($operators as $operator) {
            $operator->managers()->attach(
                $users->random(rand(2, 5))->pluck('id')
            );
        }
    }
}
