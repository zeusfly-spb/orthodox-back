<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Note;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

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

    public function syncNotes(array $notesData, bool $deleteMissing = true): Collection
    {
        $currentNotes = $this->notes()->get();
        $updatedNotes = collect();
        $processedIds = [];

        foreach ($notesData as $noteData) {
            $note = $this->processNote($noteData);
            $updatedNotes->push($note);

            if ($note->getKey()) {
                $processedIds[] = $note->getKey();
            }
        }

        // Delete missing note id's
        if ($deleteMissing) {
            $notesToDelete = $currentNotes->whereNotIn('id', $processedIds);
            foreach ($notesToDelete as $noteToDelete) {
                $noteToDelete->delete();
            }
        }

        return $updatedNotes;
    }

    protected function processNote(array $noteData): Note
    {
        $noteId = data_get($noteData, 'id');

        if (! empty($noteId)) {
            /** @var Note $note */
            $note = $this->notes()->find($noteId);

            if ($note) {
                $note->update($this->prepareNoteAttributes($noteData));

                return $note;
            }
        }

        return $this->notes()->create($this->prepareNoteAttributes($noteData));
    }

    protected function prepareNoteAttributes(array $data): array
    {
        return [
            'title' => data_get($data, 'title'),
            'content' => data_get($data, 'content'),
            'type' => data_get($data, 'type'),
            'metadata' => data_get($data, 'metadata'),
            'is_private' => data_get($data, 'is_private', false),
        ];
    }
}
