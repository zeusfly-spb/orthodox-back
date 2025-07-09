<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Roles;
use App\Models\TourOperator\TourOperator;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RoleSeeder::class]);

        $tourOperator = TourOperator::query()->first();

        $admin = User::factory()->create([
            'name' => 'SystemAdmin',
            'email' => 'admin@example.com',
            'full_name' => 'Администратор Системы',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole(Roles::SYSTEM_ADMIN->value);

        $moderator = User::factory()->create([
            'name' => 'SystemModerator',
            'email' => 'editor@example.com',
            'full_name' => 'Менеджер системы',
            'password' => Hash::make('password'),
        ]);
        $moderator->assignRole(Roles::SYSTEM_MODERATOR->value);

        $tour_admin = User::factory()->create([
            'name' => 'TourAdmin',
            'email' => 'tour-admin@example.com',
            'full_name' => 'Администратор Турфирмы',
            'password' => Hash::make('password'),
            'tour_operator_id' => $tourOperator->getKey(),
        ]);
        $tour_admin->assignRole(Roles::TOUR_ADMIN->value);

        $tour_manager = User::factory()->create([
            'name' => 'TourManager',
            'email' => 'tour-manager@example.com',
            'full_name' => 'Менеджер Турфирмы',
            'password' => Hash::make('password'),
            'tour_operator_id' => $tourOperator->getKey(),
        ]);
        $tour_manager->assignRole(Roles::TOUR_MANAGER->value);

        User::factory(5)->create()->each(function ($user) {
            $user->assignRole(Roles::USER->value);
        });
    }
}
