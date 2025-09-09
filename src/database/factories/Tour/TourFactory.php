<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\Tour>
 */
class TourFactory extends Factory
{
    protected $model = Tour::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $duration = $this->faker->numberBetween(1, 7);

        return [
            'title' => $this->faker->sentence(3),
            'route' => $this->faker->city.' - '.$this->faker->city,
            'description' => $this->faker->paragraph(3),
            'duration' => $duration,
            'price' => $this->faker->numberBetween(1000000, 10000000), // in cents
            'seats' => $this->faker->numberBetween(10, 30),
            'date' => now()->addDays(10)->format('Y-m-d'),
            'date_start' => now()->addDays(10)->format('Y-m-d'),
            'date_end' => now()->addDays(10 + ($duration - 1))->format('Y-m-d'),
            'time' => now()->addDays(10)->format('H:i'),
            'tour_operator_id' => TourOperator::factory(),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function configure(): static
    {
        return $this;
    }
}
