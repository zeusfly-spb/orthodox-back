<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TourOperator\TourOperator;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use SplFileObject;

class TourOperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $collection = $this->getJsonDataSet();

        if (empty($collection)) {
            TourOperator::factory()
                ->count(10)
                ->create();
        } else {
            foreach ($collection as $item) {
                $operator = TourOperator::query()->create([
                    'name' => $item['name'] ?? null,
                    'type' => 'ПЦ',
                    'json_attributes' => [
                        'number' => $item['number'] ?? null,
                        'date' => $item['date'] ?? null,
                    ],
                ]);

                $operator->legalRequisite()->create([
                    'title' => 'Реквизиты',
                    'legal_name' => $item['name'],
                    'legal_address' => $item['legal_address'] ?? null,
                    'real_address' => $item['real_address'] ?? null,
                    'json_attributes' => [
                        'number' => $item['number'] ?? null,
                        'date' => $item['date'] ?? null,
                    ],
                ]);

                $operator->storeGeoLocation(
                    $faker->latitude(),
                    $faker->longitude()
                );
            }
        }
    }

    protected function getJsonDataSet(): array
    {
        $filePath = database_path('seeders/data/tour_centers.json');

        if (! file_exists($filePath)) {
            dump('File not found');

            return [];
        }

        $file = new SplFileObject($filePath, 'r');

        $jsonContent = $file->fread($file->getSize());
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            dump('JSON decode error: '.json_last_error_msg());

            return [];
        }

        return $data;
    }
}
