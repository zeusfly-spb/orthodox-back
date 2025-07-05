<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasCategories
{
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
