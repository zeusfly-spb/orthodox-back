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
        $admin = Role::create(['name' => Roles::SYSTEM_ADMIN->value]);
        $editor = Role::create(['name' => Roles::SYSTEM_EDITOR->value]);
        $tourAdmin = Role::create(['name' => Roles::TOUR_ADMIN->value]);
        $tourManager = Role::create(['name' => Roles::TOUR_MANAGER->value]);
        $user = Role::create(['name' => Roles::USER->value]);
    }
}
