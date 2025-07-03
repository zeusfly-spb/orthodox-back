<?php

declare(strict_types=1);

namespace Database\Factories\Tour;

use App\Models\Tag;
use App\Models\Tour\Tour;
use App\Models\TourOperator;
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
        return [
            'title' => $this->faker->sentence(3),
            'route' => $this->faker->city.' - '.$this->faker->city,
            'description' => $this->faker->paragraph(3),
            'duration' => $this->faker->numberBetween(1, 7),
            'price' => $this->faker->numberBetween(1000, 10000),
            'seats' => $this->faker->numberBetween(10, 30),
            'tour_operator_id' => TourOperator::factory(),
            'tour_type_id' => $this->faker->numberBetween(1, 3),
            'tour_transport_id' => $this->faker->numberBetween(1, 5),
            'tour_category_id' => $this->faker->numberBetween(1, 4),
            'tour_status_id' => 1,
            'is_active' => $this->faker->boolean(80),
            'ownerable_type' => TourOperator::class,
            'ownerable_id' => TourOperator::factory(),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Tour $model): void {
            $tags = Tag::query()->inRandomOrder()->limit(2)->pluck('id')->toArray();
            $model->addTags($tags);
        });
    }
}
