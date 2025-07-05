<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasCategories
{
    public static function bootHasCategories(): void
    {
        static::deleting(function (Model $model): void {
            if ($model->categories()->exists() && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())) {
                $model->categories()->delete();
            }
        });
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable', null, null, null, 'id', 'id');
    }

    public function syncCategories(array $categories): void
    {
        $this->categories()->sync($categories);
    }

    public function removeCategories(): void
    {
        $this->categories()->detach();
    }
}
