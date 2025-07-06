<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\LegalEntityRequisite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasLegalRequisite
{
    public static function bootHasLegalRequisite(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'legalRequisite') && $model->legalRequisite()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->legalRequisite()->delete();
            }
        });
    }

    public function legalRequisite(): MorphOne
    {
        return $this->morphOne(LegalEntityRequisite::class, 'requisitable');
    }

    public function hasLegalRequisite(): bool
    {
        return $this->legalRequisite()->exists();
    }
}
