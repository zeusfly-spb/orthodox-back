<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\Tour;
use App\Models\Tour\TourService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourService>
 */
class TourServiceFactory extends Factory
{
    protected $model = TourService::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'title' => $this->faker->words(3, true),
            'description' => $this->faker->sentence,
            'price' => $this->faker->numberBetween(10000, 200000), // in cents
            'is_active' => $this->faker->boolean(90),
        ];
    }
}
