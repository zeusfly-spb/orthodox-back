<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class IsOwnedByScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (! Auth::check()) {
            return;
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->hasRole(Roles::SYSTEM_ADMIN->value)) {
            return;
        }

        $owner = $user->tourOperators()->first();

        $builder->where(fn (Builder $builder) => $builder
            ->where('ownerable_type', $owner::class)
            ->where('ownerable_id', $owner->getKey())
        );
    }
}
