<?php

declare(strict_types=1);

namespace Database\Factories\TourOperator;

use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TourOperator\TourOperator>
 */
class TourOperatorFactory extends Factory
{
    protected $model = TourOperator::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'type' => $this->faker->randomElement(['TA', 'TO', 'DMC']),
            'inn' => $this->faker->numerify('##########'),
            'ogrn' => $this->faker->numerify('############'),
            'kpp' => $this->faker->numerify('#########'),
            'okpo' => $this->faker->numerify('########'),
            'email' => $this->faker->unique()->companyEmail,
            'phone' => $this->faker->phoneNumber,
            'legal_address' => $this->faker->address,
            'real_address' => $this->faker->address,
            'json_attributes' => [
                'website' => $this->faker->url,
                'description' => $this->faker->paragraph,
            ],
            'is_active' => $this->faker->boolean(90),
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function configure(): Factory|self
    {
        return $this->afterCreating(function (TourOperator $model) {
            $model->storeGeoLocation(
                $this->faker->latitude(56.32, 56.33),
                $this->faker->longitude(44.00, 44.01)
            );
        });
    }
}
