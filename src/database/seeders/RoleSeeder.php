<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Roles;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => Roles::SYSTEM_ADMIN->value]);
        Role::create(['name' => Roles::SYSTEM_MODERATOR->value]);
        Role::create(['name' => Roles::TOUR_ADMIN->value]);
        Role::create(['name' => Roles::TOUR_MANAGER->value]);
        Role::create(['name' => Roles::USER->value]);
    }
}
