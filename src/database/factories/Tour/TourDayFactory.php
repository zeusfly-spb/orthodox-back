<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\Tour;
use App\Models\Tour\TourDay;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourDay>
 */
class TourDayFactory extends Factory
{
    protected $model = TourDay::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'title' => 'День '.$this->faker->numberBetween(1, 7).': '.$this->faker->words(3, true),
            'description' => $this->faker->paragraph(2),
            'date' => $this->faker->dateTimeBetween('+1 week', '+1 month')->format('Y-m-d'),
            'order_column' => $this->faker->numberBetween(1, 7),
        ];
    }
}
