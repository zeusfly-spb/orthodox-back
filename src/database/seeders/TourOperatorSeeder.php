<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TourOperator;
use Illuminate\Database\Seeder;

class TourOperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TourOperator::factory()
            ->count(10)
            ->create();
    }
}
