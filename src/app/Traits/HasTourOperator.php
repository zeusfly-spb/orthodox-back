<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait HasTourOperator
{
    public static function bootHasTourOperator(): void
    {
        /** @var User $user */
        $user = Auth::user();
        $tourOperator = $user?->currentTourOperator;

        static::creating(fn (Model $model) => $model->attributes['tour_operator_id'] = $tourOperator?->getKey());
    }
}
