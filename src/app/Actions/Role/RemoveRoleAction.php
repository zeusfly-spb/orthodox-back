<?php

declare(strict_types=1);

namespace App\Actions\Role;

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final class RemoveRoleAction
{
    public function handle(User $user, string $role): bool
    {
        $actor = Auth::user();

        if ($actor instanceof User && $actor->hasRole(Roles::SYSTEM_ADMIN->value)) {
            $user->removeRole($role);

            return true;
        }

        return false;
    }
}
