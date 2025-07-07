<?php

declare(strict_types=1);

namespace Database\Factories\Entity;

use App\Models\Entity\EntityType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entity\EntityType>
 */
class EntityTypeFactory extends Factory
{
    protected $model = EntityType::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->word(),
            'slug' => $this->faker->word(),
            'description' => $this->faker->paragraph(2),
            'is_active' => true,
        ];
    }
}
