<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tour\Tour;
use App\Models\TourOperator;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operatorFirst = TourOperator::query()->first();

        Tour::factory()->create([
            'title' => 'Экскурсия по историческому центру',
            'route' => 'Исторический центр города',
            'description' => 'Увлекательная экскурсия по самым значимым местам исторического центра',
            'duration' => 3,
            'price' => 1500,
            'seats' => 20,
            'tour_type_id' => 1,
            'tour_transport_id' => 1,
            'tour_category_id' => 1,
            'tour_status_id' => 1,
            'is_active' => true,
            'ownerable_type' => TourOperator::class,
            'ownerable_id' => $operatorFirst->getKey(),
        ]);

        Tour::factory()->create([
            'title' => 'Гастрономический тур',
            'route' => 'Лучшие рестораны города',
            'description' => 'Знакомство с местной кухней в лучших ресторанах',
            'duration' => 4,
            'price' => 3500,
            'seats' => 30,
            'tour_type_id' => 1,
            'tour_transport_id' => 1,
            'tour_category_id' => 1,
            'tour_status_id' => 1,
            'is_active' => true,
            'ownerable_type' => TourOperator::class,
            'ownerable_id' => $operatorFirst->getKey(),
        ]);

        Tour::factory(3)->create([
            'ownerable_type' => TourOperator::class,
            'ownerable_id' => $operatorFirst->getKey(),
        ]);
    }
}
