<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LegalEntityRequisite>
 */
class LegalEntityRequisiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'legal_name' => $this->faker->name(),
            'inn' => $this->faker->numerify('##########'),
            'ogrn' => $this->faker->numerify('############'),
            'ogrn_date' => $this->faker->date(),
            'kpp' => $this->faker->numerify('#########'),
            'okpo' => $this->faker->numerify('##########'),
            'legal_address' => $this->faker->address,
            'real_address' => $this->faker->address,
        ];
    }
}
