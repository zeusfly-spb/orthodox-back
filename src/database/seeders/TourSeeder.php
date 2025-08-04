<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = TourOperator::query()->first();

        $tourType = \Aliziodev\LaravelTaxonomy\Facades\Taxonomy::findBySlug('tour-types', 'tourType');
        $typeChildren = $tourType?->getChildren()->pluck('id')->toArray();

        $tourTransport = \Aliziodev\LaravelTaxonomy\Facades\Taxonomy::findBySlug('tour-transports', 'tourTransport');
        $transportChildren = $tourTransport?->getChildren()->pluck('id')->toArray();

        $tourCategory = \Aliziodev\LaravelTaxonomy\Facades\Taxonomy::findBySlug('tour-categories', 'tourCategory');
        $categoryChildren = $tourCategory?->getChildren()->pluck('id')->toArray();

        $tourStatus = \Aliziodev\LaravelTaxonomy\Facades\Taxonomy::findBySlug('tour-statuses', 'tourStatus');
        $statusChildren = $tourStatus?->getChildren()->pluck('id')->toArray();

        $tour = Tour::factory()->create([
            'title' => 'Экскурсия по историческому центру',
            'route' => 'Исторический центр города',
            'description' => 'Увлекательная экскурсия по самым значимым местам исторического центра',
            'duration' => 3,
            'price' => 1500,
            'seats' => 20,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'tour_operator_id' => $operator->getKey(),
            //            'tour_type_id' => 1,
            //            'tour_transport_id' => 1,
            //            'tour_category_id' => 1,
            //            'tour_status_id' => 1,
            'is_active' => true,
        ]);
        $tour->attachTaxonomies([
            fake()->randomElement($typeChildren),
            fake()->randomElement($transportChildren),
            fake()->randomElement($categoryChildren),
            fake()->randomElement($statusChildren),
        ]);

        $tour2 = Tour::factory()->create([
            'title' => 'Гастрономический тур',
            'route' => 'Лучшие рестораны города',
            'description' => 'Знакомство с местной кухней в лучших ресторанах',
            'duration' => 4,
            'price' => 3500,
            'seats' => 30,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'tour_operator_id' => $operator->getKey(),
            //            'tour_type_id' => 1,
            //            'tour_transport_id' => 1,
            //            'tour_category_id' => 1,
            //            'tour_status_id' => 1,
            'is_active' => true,
        ]);
        $tour2->attachTaxonomies([
            fake()->randomElement($typeChildren),
            fake()->randomElement($transportChildren),
            fake()->randomElement($categoryChildren),
            fake()->randomElement($statusChildren),
        ]);

        Tour::factory(3)->create([
            'tour_operator_id' => $operator->getKey(),
        ]);
    }
}
