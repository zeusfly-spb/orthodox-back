<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTags
{
    public static function bootHasTags(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'tags') && $model->tags()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->tags()->delete();
            }
        });
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function syncTags(array $tags): void
    {
        $this->tags()->sync($tags);
    }

    public function syncTagsWithoutDetaching(array $tags): void
    {
        $this->tags()->syncWithoutDetaching($tags);
    }

    public function addTags(array $tags): void
    {
        $this->tags()->attach($tags);
    }

    public function removeTags(array $tags): void
    {
        $this->tags()->detach($tags);
    }
}
