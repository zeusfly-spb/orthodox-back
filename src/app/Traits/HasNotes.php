<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Note;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasNotes
{
    public static function bootHasNotes(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'notes') && $model->notes()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->notes()->delete();
            }
        });
    }

    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function addNote(string $title, string $content, ?array $metadata = null, bool $isPrivate = false): Note
    {
        return $this->notes()->create([
            'title' => $title,
            'content' => $content,
            'metadata' => $metadata,
            'is_private' => $isPrivate,
        ]);
    }
}
