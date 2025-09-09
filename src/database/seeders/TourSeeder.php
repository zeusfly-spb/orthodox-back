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

        $parentTour = Tour::factory()->create([
            'title' => 'Экскурсия по историческому центру',
            'route' => 'Исторический центр города',
            'description' => 'Увлекательная экскурсия по самым значимым местам исторического центра',
            'duration' => 3,
            'price' => 1500000, // in cents
            'seats' => 20,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'date_start' => now()->addDays(1)->format('Y-m-d'),
            'date_end' => now()->addDays(3)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'is_template' => true,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);

        $tour = Tour::factory()->create([
            'title' => 'Экскурсия по историческому центру',
            'route' => 'Исторический центр города',
            'description' => 'Увлекательная экскурсия по самым значимым местам исторического центра',
            'duration' => 3,
            'price' => 1500000, // in cents
            'seats' => 20,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'date_start' => now()->addDays(1)->format('Y-m-d'),
            'date_end' => now()->addDays(3)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'tour_operator_id' => $operator->getKey(),
            Tour::TEMPLATE_KEY => $parentTour->getKey(),
        ]);
        $tour->attachTaxonomies([
            fake()->randomElement($typeChildren),
            fake()->randomElement($transportChildren),
            fake()->randomElement($categoryChildren),
            fake()->randomElement($statusChildren),
        ]);
        // TourPoints
        $point = $tour->points()->create([
            'title' => 'Пункт один',
            'description' => 'Пункт на карте без объекта',
            'time' => now()->setTime(14, 0)->format('H:i'),
            'order_column' => 1,
        ]);
        $point->storeGeoLocation(64.54566, 40.542587);

        $point2 = $tour->points()->create([
            'title' => 'Пункт два',
            'description' => 'Пункт на карте без объекта',
            'time' => now()->setTime(15, 0)->format('H:i'),
            'order_column' => 1,
        ]);
        $point2->storeGeoLocation(53.198581, 50.103131);

        $parentTour2 = Tour::factory()->create([
            'title' => 'Гастрономический тур',
            'route' => 'Лучшие рестораны города',
            'description' => 'Знакомство с местной кухней в лучших ресторанах',
            'duration' => 4,
            'price' => 3500000, // in cents
            'seats' => 30,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'date_start' => now()->addDays(1)->format('Y-m-d'),
            'date_end' => now()->addDays(4)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'is_template' => true,
            'is_active' => true,
            'tour_operator_id' => $operator->getKey(),
        ]);

        $tour2 = Tour::factory()->create([
            'title' => 'Гастрономический тур',
            'route' => 'Лучшие рестораны города',
            'description' => 'Знакомство с местной кухней в лучших ресторанах',
            'duration' => 4,
            'price' => 3500000, // in cents
            'seats' => 30,
            'date' => now()->addDays(1)->format('Y-m-d'),
            'date_start' => now()->addDays(1)->format('Y-m-d'),
            'date_end' => now()->addDays(4)->format('Y-m-d'),
            'time' => now()->addDays(1)->format('H:i'),
            'tour_operator_id' => $operator->getKey(),
            Tour::TEMPLATE_KEY => $parentTour2->getKey(),
        ]);
        $tour2->attachTaxonomies([
            fake()->randomElement($typeChildren),
            fake()->randomElement($transportChildren),
            fake()->randomElement($categoryChildren),
            fake()->randomElement($statusChildren),
        ]);

        Tour::factory(3)->configure()->create([
            'tour_operator_id' => $operator->getKey(),
            Tour::TEMPLATE_KEY => $parentTour->getKey(),
        ]);
    }
}
