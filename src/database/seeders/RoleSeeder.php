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
        $admin = Role::create(['name' => Roles::ADMIN->value]);
        $member = Role::create(['name' => Roles::MEMBER->value]);
        $contributor = Role::create(['name' => Roles::CONTRIBUTOR->value]);
        $seller = Role::create(['name' => Roles::SELLER->value]);
        $editor = Role::create(['name' => Roles::EDITOR->value]);
        $user = Role::create(['name' => Roles::USER->value]);
    }
}
