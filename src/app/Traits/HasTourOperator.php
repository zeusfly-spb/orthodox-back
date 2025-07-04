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
        static::creating(fn (Model $model): int|string|null => $model->attributes['tour_operator_id'] = static::getAttributeKey());
    }

    public function initializeHasTourOperator(): void
    {
        $this->fillable[] = 'tour_operator_id';
        $this->attributes['tour_operator_id'] = static::getAttributeKey();
    }

    protected static function getAttributeKey(): int|string|null
    {
        /** @var User $user */
        $user = Auth::user();

        return $user?->currentTourOperator?->getKey();
    }
}
