<?php

declare(strict_types=1);

namespace Database\Factories\TourOperator;

use App\Models\TourOperator\TourOperator;
use App\Models\TourOperator\TourOperatorManager;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TourOperator\TourOperatorManager>
 */
class TourOperatorManagerFactory extends Factory
{
    protected $model = TourOperatorManager::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tour_operator_id' => TourOperator::factory(),
        ];
    }
}
