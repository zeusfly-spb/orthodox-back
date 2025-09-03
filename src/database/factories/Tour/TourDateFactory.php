<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\Tour;
use App\Models\Tour\TourDate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourDate>
 */
class TourDateFactory extends Factory
{
    protected $model = TourDate::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'datetime' => $this->faker->dateTimeBetween('+1 week', '+3 months'),
            'date' => $this->faker->dateTimeBetween('+1 week', '+3 months'),
            'seats' => $this->faker->numberBetween(10, 30),
        ];
    }
}
