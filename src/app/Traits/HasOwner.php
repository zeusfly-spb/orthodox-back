<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\TourOperator;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

trait HasOwner
{
    public static function bootHasOwner(): void
    {
        static::creating(function (Model $model): void {
            /** @var User $user */
            $user = auth()->user();
            $ownerableKey = $user?->currentTourOperatorKey();

            if (
                $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'ownerable_id')
                && (! isset($model->attributes['ownerable_id']) && isset($ownerableKey))
            ) {
                $model->attributes['ownerable_type'] = TourOperator::class;
                $model->attributes['ownerable_id'] = $ownerableKey;
            }
        });
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeOwnedBy(Builder $query, Model $owner): Builder
    {
        return $query->where('ownerable_type', $owner::class)
            ->where('ownerable_id', $owner->getKey());
    }

    public function setOwner(Model $owner): void
    {
        $this->setAttribute('ownerable_type', $owner::class);
        $this->setAttribute('ownerable_id', $owner->getKey());
    }

    public function isOwnedBy(Model $owner): bool
    {
        if (is_null($this->getAttribute('ownerable_type')) || is_null($this->getAttribute('ownerable_id'))) {
            return false;
        }

        return $this->getAttribute('ownerable_type') === $owner::class
            && $this->getAttribute('ownerable_id') === $owner->getKey();
    }
}
