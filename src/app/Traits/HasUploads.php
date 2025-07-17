<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Upload;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HasUploads
{
    use HasStorage;

    public function uploads(): MorphMany
    {
        return $this->morphMany(Upload::class, 'uploadable');
    }

    public function storeUploads(array $files, string $collection = 'default', array $customProperties = []): array
    {
        $uploads = [];
        foreach ($files as $file) {
            $uploads[] = $this->storeUpload($file, $collection, $customProperties);
        }

        return $uploads;
    }

    public function getUploads(string $collection = 'default'): Collection
    {
        return $this->uploads()->where('collection', $collection)->orderBy('order_column')->get();
    }

    public function getFirstUpload(string $collection = 'default'): ?Upload
    {
        return $this->uploads()->where('collection', $collection)->orderBy('order_column')->first();
    }

    public function getUploadPath(string $collection = 'default'): string
    {
        return $this->getStoragePath($collection, Upload::UPLOADS_FOLDER_NAME);
    }

    public function deleteUpload(Upload $upload): bool
    {
        Storage::disk($upload->getAttribute('disk'))->delete($upload->getAttribute('path'));

        return $upload->delete();
    }

    public function clearUploads(string $collection = 'default'): void
    {
        $uploads = $this->uploads()->where('collection', $collection)->get();

        foreach ($uploads as $upload) {
            $this->deleteUpload($upload);
        }
    }

    protected function storeUpload(UploadedFile $file, string $collection = 'default', array $customProperties = [], string $disk = 'public', $storeOptions = []): Upload
    {
        $originalName = $file->getClientOriginalName();
        $filename = uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs(
            $this->getUploadPath($collection),
            $filename,
            [...['disk' => $disk], ...$storeOptions]
        );

        return $this->uploads()->create([
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'disk' => $disk,
            'size' => $file->getSize(),
            'collection' => $collection,
            'json_attributes' => $customProperties,
            'order_column' => $this->uploads()->where('collection', $collection)->count() + 1,
        ]);
    }
}
