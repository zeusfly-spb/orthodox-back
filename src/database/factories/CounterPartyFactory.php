<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CounterParty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CounterParty>
 */
class CounterPartyFactory extends Factory
{
    protected $model = CounterParty::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'email' => $this->faker->companyEmail,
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
        return $this->afterCreating(function (CounterParty $model) {
            $model->legalRequisite()->create([
                'title' => $model->name,
                'legal_name' => $model->name,
                'inn' => $this->faker->numerify('##########'),
                'ogrn' => $this->faker->numerify('############'),
                'ogrn_date' => $this->faker->date(),
                'kpp' => $this->faker->numerify('#########'),
                'okpo' => $this->faker->numerify('##########'),
                'legal_address' => $this->faker->address,
                'real_address' => $this->faker->address,
            ]);
        });
    }
}
