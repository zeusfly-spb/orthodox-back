<?php

declare(strict_types=1);

namespace Database\Factories\Entity;

use App\Models\Entity\Entity;
use App\Models\Entity\EntityType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entity\Entity>
 */
class EntityFactory extends Factory
{
    protected $model = Entity::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['hotel', 'restaurant', 'museum', 'attraction', 'transport'];

        return [
            'name' => $this->faker->company,
            'type' => $this->faker->randomElement($types),
            'email' => $this->faker->companyEmail,
            'phone' => $this->faker->phoneNumber,
            'entity_type_id' => EntityType::factory(),
            'seats' => $this->faker->numberBetween(10, 100),
            'is_active' => $this->faker->boolean(90),
        ];
    }

    /**
     * Метод для создания геолокации после создания Entity
     *
     * {@inheritDoc}
     */
    public function configure(): Factory|self
    {
        return $this->afterCreating(function (Entity $entity) {
            $entity->storeGeoLocation(
                $this->faker->latitude(56.32, 56.33),
                $this->faker->longitude(44.00, 44.01)
            );

            $entity->storeGeoArea([
                [56.3285, 44.0015], [56.3285, 44.0025],
                [56.3275, 44.0025], [56.3275, 44.0015],
                [56.3285, 44.0015],
            ]);
        });
    }
}
