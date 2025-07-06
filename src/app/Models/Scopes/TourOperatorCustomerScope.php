<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TourOperatorCustomerScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        /** @var User $user */
        $user = Auth::user();

        if (Auth::check() && $user->hasRole(Roles::SYSTEM_ADMIN->value)) {
            return;
        }

        if (! Auth::check() || ! $user->currentTourOperator) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }

        $operatorId = $user->currentTourOperator->getKey();

        $builder->where(fn (Builder $builder) => $builder
            ->where('tour_operator_id', $operatorId)
            ->orWhereHas('bookings.tour', fn (Builder $q) => $q->where('tour_operator_id', $operatorId))
        );
    }

    public function scopeWithoutTourOperatorCustomer(Builder $query): Builder
    {
        return $query->withoutGlobalScope(self::class);
    }
}
