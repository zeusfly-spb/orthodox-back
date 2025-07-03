<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\TourOperator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

trait HasOwner
{
    public static function bootHasOwner(): void
    {
        static::creating(function (Model $model): void {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $ownerableKey = $user?->currentOperatorKey();

            if (! property_exists($model, 'ownerable_type') || $model->ownerable_type === null || isset($ownerableKey)) {
                $model->attributes['ownerable_type'] = TourOperator::class;
                $model->attributes['ownerable_id'] = $ownerableKey;
            }
        });
    }

    /**
     * Scope для выборки записей по владельцу
     */
    public function scopeOwnedBy(Builder $query, Model $owner): Builder
    {
        return $query->where('ownerable_type', $owner::class)
            ->where('ownerable_id', $owner->getKey());
    }

    /**
     * Получить владельца записи
     */
    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Присвоить владельца записи
     */
    public function setOwner(Model $owner): void
    {
        $this->setAttribute('ownerable_type', $owner::class);
        $this->setAttribute('ownerable_id', $owner->getKey());
    }

    /**
     * Проверить, принадлежит ли запись указанному владельцу
     */
    public function isOwnedBy(Model $owner): bool
    {
        if (is_null($this->getAttribute('ownerable_type')) || is_null($this->getAttribute('ownerable_id'))) {
            return false;
        }

        return $this->getAttribute('ownerable_type') === $owner::class
            && $this->getAttribute('ownerable_id') === $owner->getKey();
    }
}
