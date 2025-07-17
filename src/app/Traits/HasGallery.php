<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\ImageSizes;
use App\Models\Image;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageManagerInterface;

trait HasGallery
{
    use HasStorage;

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function addImages(array $files, string $gallery = 'default', array $attributes = [], string $disk = 'public', $storeOptions = []): array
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
        return $this->getStoragePath($gallery, Image::IMAGE_FOLDER_NAME);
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
            ->where('gallery', $image->getAttribute('gallery'))
            ->update(['is_featured' => false]);

        // Устанавливаем выбранное фото как featured
        $image->update(['is_featured' => true]);
    }

    protected function addImage(UploadedFile $file, string $gallery = 'default', array $attributes = [], string $disk = 'public', $storeOptions = []): Image
    {
        $manager = new ImageManager(new Driver());

        // Создаем директорию если не существует
        $storagePath = $this->getGalleryPath($gallery);

        if (! Storage::disk($disk)->exists($storagePath)) {
            Storage::disk($disk)->makeDirectory($storagePath);
        }

        // Читаем изображение для получения данных
        $image = $manager->read($file->getPathname());

        // Генерируем уникальное имя файла
        $originalName = $file->getClientOriginalName();
        $filename = uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs($storagePath, $filename, [...['disk' => $disk], ...$storeOptions]);

        // Создаем миниатюру
        $this->createThumbnail($manager, $disk, $file, $storagePath, $filename);

        return $this->images()->create(array_merge([
            'title' => pathinfo($originalName, PATHINFO_FILENAME),
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'disk' => $disk,
            'size' => $file->getSize(),
            'width' => $image->width(),
            'height' => $image->height(),
            'gallery' => $gallery,
            'metadata' => ['exif' => $image->exif()],
            'order_column' => $this->images()->where('gallery', $gallery)->count() + 1,
        ], $attributes));
    }

    protected function createThumbnail(ImageManagerInterface $manager, string $disk, UploadedFile $file, string $storagePath, string $filename): void
    {
        $thumbnailPath = $storagePath.'/'.Str::lower(Str::plural(ImageSizes::THUMB->name));

        if (! Storage::disk($disk)->exists($thumbnailPath)) {
            Storage::disk($disk)->makeDirectory($thumbnailPath);
        }

        // Создаем миниатюру
        $thumbnail = $manager->read($file->getPathname())
            ->scaleDown((int) ImageSizes::THUMB->value);

        $thumbnail->save(Storage::disk($disk)->path("{$thumbnailPath}/{$filename}"));
    }
}
