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
                    $model->attributes['slug'] = $model->generateSlugUnique($model->attributes[$source]);
                }
            }
        });

        static::updating(function (Model $model): void {
            if ($model->isDirty('slug') && empty($model->attributes['slug'])) {
                $source = static::slugSourceAttribute();

                if (! empty($model->attributes[$source])) {
                    $model->attributes['slug'] = $model->generateSlugUnique($model->attributes[$source]);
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
            $this->forceFill(['slug' => $this->generateSlugUnique($this->attributes[$source])]);
        }
    }

    public function slug(): string
    {
        return (string) $this->attributes['slug'];
    }

    public function setSlugAttribute(string $slug): void
    {
        $this->attributes['slug'] = $this->generateSlugUnique($slug);
    }

    protected static function slugSourceAttribute(): string
    {
        return 'title';
    }

    protected static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $query = static::query()->where('slug', $slug);

        if (method_exists(static::class, 'bootSoftDeletes')) {
            $query->withTrashed();
        }

        $query->when($excludeId, fn ($query) => $query->where('id', '!=', $excludeId));

        return $query->exists();
    }

    protected function generateSlugUnique(string $value, ?int $excludeId = null, int $maxCount = 10): string
    {
        $baseSlug = Str::slug($value) ?: Str::random(5);
        $slug = $baseSlug;
        $counter = 1;

        while (static::slugExists($slug, $excludeId)) {
            $slug = $baseSlug.'-'.$counter++;

            if ($counter >= $maxCount) {
                break;
            }
        }

        return $slug;
    }
}
