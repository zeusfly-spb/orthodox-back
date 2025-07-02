<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->first();

        Customer::factory()->create([
            'firstname' => 'Иван',
            'lastname' => 'Петров',
            'patronymic' => 'Сергеевич',
            'email' => 'ivan.petrov@example.com',
            'phone' => '+79991112233',
            'passport_serial_number' => '1234 567890',
            'passport_series' => '1234',
            'passport_number' => '567890',
            'ownerable_type' => User::class,
            'ownerable_id' => $admin->id,
        ]);

        Customer::factory()->create([
            'firstname' => 'Мария',
            'lastname' => 'Сидорова',
            'patronymic' => 'Ивановна',
            'email' => 'maria.sidorova@example.com',
            'phone' => '+79994445566',
            'passport_serial_number' => '9876 543210',
            'passport_series' => '9876',
            'passport_number' => '543210',
            'ownerable_type' => User::class,
            'ownerable_id' => $admin->id,
        ]);

        Customer::factory(10)->create();
    }
}
