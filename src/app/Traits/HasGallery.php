<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Image;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;

trait HasGallery
{
    use HasStorageKey;

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function addImage(UploadedFile $file, string $gallery = 'default', array $attributes = []): Image
    {
        $manager = new ImageManager(new Driver());

        // Создаем директорию если не существует
        $storagePath = $this->getGalleryPath($gallery);
        Storage::disk('public')->makeDirectory($storagePath);

        // Читаем изображение для получения данных
        $image = $manager->read($file->getPathname());

        // Генерируем уникальное имя файла
        $originalName = $file->getClientOriginalName();
        $filename = uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs($storagePath, $filename, ['disk' => 'public']);

        // Создаем миниатюру
        $this->createThumbnail($manager, $file, $storagePath, $filename);

        return $this->images()->create(array_merge([
            'title' => pathinfo($originalName, PATHINFO_FILENAME),
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'size' => $file->getSize(),
            'width' => $image->width(),
            'height' => $image->height(),
            'gallery' => $gallery,
            'metadata' => ['exif' => $image->exif()],
            'order_column' => $this->images()->where('gallery', $gallery)->count() + 1,
        ], $attributes));
    }

    public function addImages(array $files, string $gallery = 'default', array $attributes = []): array
    {
        $images = [];
        foreach ($files as $file) {
            $images[] = $this->addImage($file, $gallery, $attributes);
        }

        return $images;
    }

    public function getGallery(string $gallery = 'default'): Collection
    {
        return $this->images()
            ->where('gallery', $gallery)
            ->orderBy('order_column')
            ->get();
    }

    public function getFeaturedImage(string $gallery = 'default'): ?Image
    {
        return $this->images()
            ->where('gallery', $gallery)
            ->where('is_featured', true)
            ->first();
    }

    public function getGalleryPath(string $gallery = 'default'): string
    {
        return Image::IMAGE_FOLDER_NAME.'/'.mb_strtolower(class_basename($this)).'/'.$this->getStorageKey().'/'.$gallery;
    }

    public function deleteImage(Image $image): bool
    {
        // Удаляем основное изображение и миниатюру
        Storage::disk($image->getAttribute('disk'))->delete($image->getAttribute('path'));
        Storage::disk($image->getAttribute('disk'))->delete($image->getThumbnailPath());

        return $image->delete();
    }

    public function clearGallery(string $gallery = 'default'): void
    {
        $images = $this->images()->where('gallery', $gallery)->get();

        foreach ($images as $image) {
            $this->deleteImage($image);
        }
    }

    public function setFeaturedImage(Image $image): void
    {
        // Сбрасываем все featured для этой галереи
        $this->images()
            ->where('gallery', $image->gallery)
            ->update(['is_featured' => false]);

        // Устанавливаем выбранное фото как featured
        $image->update(['is_featured' => true]);
    }

    protected function createThumbnail($manager, $file, string $storagePath, $filename): void
    {
        $thumbnailPath = $storagePath.'/thumbs';
        Storage::disk('public')->makeDirectory($thumbnailPath);

        $manager->read($file->getPathname())
            ->resizeDown(300, 300)
            ->save(storage_path("app/public/{$thumbnailPath}/{$filename}"));
    }
}
