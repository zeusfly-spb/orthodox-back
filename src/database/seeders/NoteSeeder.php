<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tourOperator = TourOperator::query()->first();

        $tours = Tour::query()->withoutGlobalScopes()->where('tour_operator_id', $tourOperator->getKey())->get();

        if ($tours->isNotEmpty()) {
            $notes = [
                [
                    'title' => 'Особенности погоды и климата',
                    'content' => 'Тур продолжительный и охватывает несколько регионов России, поэтому рекомендуем взять теплую одежду, дождевик, так как прогноз погоды не всегда точен.',
                    'type' => 'weather_info',
                    'tour_operator_id' => $tourOperator->getKey(),
                    'metadata' => ['category' => 'tour_info'],
                ],
                [
                    'title' => 'Особенности объекта',
                    'content' => 'Дополнительная информация об особенностях посещаемых объектов и мест.',
                    'type' => 'object_features',
                    'tour_operator_id' => $tourOperator->getKey(),
                    'metadata' => ['category' => 'tour_info'],
                ],
                [
                    'title' => 'Особые обычаи и традиции региона',
                    'content' => 'Информация о местных обычаях, традициях и правилах поведения.',
                    'type' => 'cultural_info',
                    'tour_operator_id' => $tourOperator->getKey(),
                    'metadata' => ['category' => 'tour_info'],
                ],
                [
                    'title' => 'Физическая нагрузка',
                    'content' => 'Информация об уровне физической нагрузки во время тура.',
                    'type' => 'physical_activity',
                    'tour_operator_id' => $tourOperator->getKey(),
                    'metadata' => ['category' => 'tour_info'],
                ],
                [
                    'title' => 'Рекомендации по одежде для женщин',
                    'content' => 'Женщинам рекомендуется иметь при себе платок или шарф для покрытия головы при входе в храмы. Это также может быть полезно для защиты от солнца или ветра.',
                    'type' => 'clothing_recommendations',
                    'tour_operator_id' => $tourOperator->getKey(),
                    'metadata' => ['category' => 'tour_info'],
                ],
            ];

            foreach ($tours as $tour) {
                $tour->notes()->createMany($notes);
            }
        }
    }
}
