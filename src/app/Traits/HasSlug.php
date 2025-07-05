<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function (Model $model): void {
            if (empty($model->attributes['slug'])) {
                $source = static::slugSourceAttribute();

                if (! empty($model->attributes[$source])) {
                    $model->attributes['slug'] = $model->generateUniqueSlug($model->attributes[$source]);
                }
            }
        });

        static::updating(function (Model $model): void {
            if ($model->isDirty('slug') && empty($model->attributes['slug'])) {
                $source = static::slugSourceAttribute();

                if (! empty($model->attributes[$source])) {
                    $model->attributes['slug'] = $model->generateUniqueSlug($model->attributes[$source]);
                }
            }
        });
    }

    public static function findBySlug(string $slug): static
    {
        return static::query()->where('slug', $slug)->firstOrFail();
    }

    public function initializeHasSlug(): void
    {
        $source = static::slugSourceAttribute();

        if (empty($this->attributes['slug']) && ! empty($this->attributes[$source])) {
            $this->forceFill(['slug' => $this->generateUniqueSlug($this->attributes[$source])]);
        }
    }

    public function slug(): string
    {
        return (string) $this->attributes['slug'];
    }

    public function setSlugAttribute(string $slug): void
    {
        $this->attributes['slug'] = $this->generateUniqueSlug($slug);
    }

    protected static function slugSourceAttribute(): string
    {
        return 'title';
    }

    protected function generateUniqueSlug(string $value, int $maxCount = 10): string
    {
        $slug = $originalSlug = Str::slug($value) ?: Str::random(5);
        $counter = 0;

        while ($this->slugExists($slug)) {
            $counter++;
            $slug = $originalSlug.'-'.$counter;

            if ($counter >= $maxCount) {
                break;
            }
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        if (method_exists(static::class, 'bootSoftDeletes')) {
            $query->withTrashed();
        }

        if ($this->exists) {
            $query->where($this->getKeyName(), '!=', $this->getKey());
        }

        return $query->exists();
    }
}
