<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Roles;
use App\Models\TourOperator;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RoleSeeder::class]);

        $operatorFirst = TourOperator::query()->first();

        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'full_name' => 'Администратор Системы',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole(Roles::ADMIN->value);

        $contributor = User::factory()->create([
            'name' => 'contributor',
            'email' => 'contributor@example.com',
            'full_name' => 'Менеджер Турфирмы',
            'password' => Hash::make('password'),
            'tour_operator_id' => $operatorFirst->getKey(),
        ]);
        $contributor->assignRole(Roles::CONTRIBUTOR->value);

        $editor = User::factory()->create([
            'name' => 'editor',
            'email' => 'editor@example.com',
            'full_name' => 'Экскурсовод Иванов',
            'password' => Hash::make('password'),
            'tour_operator_id' => $operatorFirst->getKey(),
        ]);
        $editor->assignRole(Roles::EDITOR->value);

        User::factory(5)->create()->each(function ($user) {
            $user->assignRole(Roles::USER->value);
        });
    }
}
