<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BankAccount>
 */
class BankAccountFactory extends Factory
{
    protected $model = BankAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'account_holder' => fake()->name(),
            'account_number' => fake()->numerify('#############'),
            'bank_name' => fake()->company(),
            'bank_bik' => fake()->numerify('########'),
            'correspondent_account' => fake()->numerify('##################'),
            'bank_inn' => fake()->numerify('##########'),
            'bank_kpp' => fake()->numerify('##########'),
            'bank_okpo' => fake()->numerify('########'),
            'bank_ogrn' => fake()->numerify('#############'),
            'bank_swift' => mb_strtoupper(fake()->bothify('??????##')),
            'bank_city' => fake()->city(),
            'bank_address' => fake()->address(),
            'is_default' => true,
            'currency' => 'RUB',
            'description' => fake()->sentence(),
        ];
    }
}
