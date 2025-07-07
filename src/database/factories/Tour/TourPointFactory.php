<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Entity\Entity;
use App\Models\Tour\Tour;
use App\Models\Tour\TourPoint;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourPoint>
 */
class TourPointFactory extends Factory
{
    protected $model = TourPoint::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'entity_id' => Entity::factory(),
            'time' => $this->faker->time('H:i'),
            'order_column' => $this->faker->numberBetween(1, 10),
        ];
    }
}
