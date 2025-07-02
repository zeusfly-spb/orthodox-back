<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTags
{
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
