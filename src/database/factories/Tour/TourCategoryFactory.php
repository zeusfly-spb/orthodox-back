<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tour\TourCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour\TourCategory>
 */
class TourCategoryFactory extends Factory
{
    protected $model = TourCategory::class;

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
