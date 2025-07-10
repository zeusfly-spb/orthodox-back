<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Enums\Roles;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BelongsToTourOperatorScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        /** @var User $user */
        $user = Auth::user();

        if (app()->runningInConsole() || Auth::check() && $user->hasRole(Roles::SYSTEM_ADMIN->value)) {
            return;
        }

        if (! Auth::check() || ! $user->tourOperator) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }

        $operatorId = $user->tourOperator->getKey();

        if ($model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'tour_operator_id')) {
            $builder->where('tour_operator_id', $operatorId);
        } elseif (method_exists($model, 'tour')) {
            $builder->whereHas('tour', fn (Builder $q) => $q->where('tour_operator_id', $operatorId));
        } elseif ($model instanceof Customer) {
            $builder->where(function (Builder $builder) use ($operatorId): void {
                $builder->where('tour_operator_id', $operatorId)
                    ->orWhereHas('bookings.tour', fn (Builder $q) => $q->where('tour_operator_id', $operatorId));
            });
        }
    }

    public function scopeWithoutTourOperator(Builder $query): Builder
    {
        return $query->withoutGlobalScope(static::class);
    }
}
