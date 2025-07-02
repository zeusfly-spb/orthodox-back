<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    protected string $slug;

    public static function findBySlug(string $slug): static
    {
        return static::query()->where('slug', $slug)->firstOrFail();
    }

    public function slug(): string
    {
        return $this->slug;
    }

    public function setSlugAttribute(string $slug): void
    {
        $this->attributes['slug'] = $this->generateUniqueSlug($slug);
    }

    protected function generateUniqueSlug(string $value, int $maxCount = 10): string
    {
        $slug = $originalSlug = Str::slug($value) ?: Str::random(5);
        $counter = 0;

        while (static::slugExists($slug, $this->exists ? $this->getAttribute('id') : null)) {
            $counter++;
            $slug = $originalSlug.'-'.$counter;

            if ($counter >= $maxCount) {
                break;
            }
        }

        return $slug;
    }

    private static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $query = static::query();

        if (method_exists($query->getModel(), 'bootSoftDeletes')) {
            $query->withTrashed();
        }

        $query->where('slug', $slug);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}
