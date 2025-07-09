<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;
use SplFileObject;

class TourOperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collection = static::getJsonDataSet();

        if (empty($collection)) {
            TourOperator::factory()
                ->count(10)
                ->create();
        } else {
            foreach ($collection as $item) {
                $jsonData = [
                    ...$item ?? null,
                ];

                $operator = TourOperator::query()->create([
                    'name' => $item['name'] ?? null,
                    'type' => 'ПЦ',
                    'diocese' => $item['diocese'] ?? null,
                    'email' => $item['email'] ?? null,
                    'phone' => $item['phone'] ?? null,
                    'description' => $item['routes'] ?? null,
                    'json_attributes' => static::recursiveArrayFilter($jsonData),
                ]);

                $operator->legalRequisite()->create([
                    'title' => 'Реквизиты',
                    'legal_name' => $item['name'],
                    'legal_address' => $item['address'] ?? null,
                    'real_address' => $item['address'] ?? null,
                ]);

                $operator->storeGeoLocation(
                    fake()->latitude(),
                    fake()->longitude()
                );

                $operator->bankAccounts()->create(BankAccount::factory()->definition());
            }
        }
    }

    protected static function recursiveArrayFilter(array $array, ?callable $callback = null): array
    {
        $callback = $callback ?: fn ($value) => ! empty($value) || $value === 0 || $value === '0';

        foreach ($array as &$value) {
            if (is_array($value)) {
                $value = static::recursiveArrayFilter($value, $callback);
            }
        }

        return array_filter($array, $callback);
    }

    protected static function getJsonDataSet(): array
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
