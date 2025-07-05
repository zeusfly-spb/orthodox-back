<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\TourType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourType>
 */
class TourTypeFactory extends Factory
{
    protected $model = TourType::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->word(),
            'slug' => $this->faker->slug(),
            'description' => $this->faker->paragraph(2),
            'is_active' => true,
        ];
    }
}
