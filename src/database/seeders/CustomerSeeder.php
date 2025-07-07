<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = TourOperator::query()->first();

        Customer::factory()->create([
            'firstname' => 'Иван',
            'lastname' => 'Петров',
            'patronymic' => 'Сергеевич',
            'email' => 'ivan.petrov@example.com',
            'phone' => '+79991112233',
            'passport_series' => '1234',
            'passport_number' => '567890',
            'tour_operator_id' => $operator->getKey(),
        ]);

        Customer::factory()->create([
            'firstname' => 'Мария',
            'lastname' => 'Сидорова',
            'patronymic' => 'Ивановна',
            'email' => 'maria.sidorova@example.com',
            'phone' => '+79994445566',
            'passport_series' => '9876',
            'passport_number' => '543210',
            'tour_operator_id' => $operator->getKey(),
        ]);

        Customer::factory()->create([
            'firstname' => 'Алексей',
            'lastname' => 'Смирнов',
            'patronymic' => 'Олегович',
            'email' => 'al.smirnoff@example.com',
            'phone' => '+79995552233',
            'passport_series' => '1934',
            'passport_number' => '727890',
            'tour_operator_id' => $operator->getKey(),
        ]);

        // Customer::factory(10)->create();
    }
}
