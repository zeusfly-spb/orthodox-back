<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName,
            'lastname' => $this->faker->lastName,
            'patronymic' => $this->faker->optional(70)->firstName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'passport_series' => $this->faker->numerify('####'),
            'passport_number' => $this->faker->numerify('######'),
            'tour_operator_id' => TourOperator::factory(),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function configure(): static
    {
        return $this;
    }

    public function forTourOperator(TourOperator|int $operator): static
    {
        return $this->state([
            'tour_operator_id' => $operator instanceof TourOperator ? $operator->id : $operator,
        ]);
    }
}
