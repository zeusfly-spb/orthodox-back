<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Image;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Очищаем папку с фотографиями
        Storage::disk('public')->deleteDirectory(Image::IMAGE_FOLDER_NAME);

        // Создаем тестовые изображения
        $images = [
            UploadedFile::fake()->image('nature.jpg', 1920, 1080),
            UploadedFile::fake()->image('portrait.jpg', 1080, 1920),
            UploadedFile::fake()->image('square.jpg', 800, 800),
        ];

        // Пример привязки к модели (например, Product)
        if (class_exists('App\Models\Entity')) {
            $model = \App\Models\Entity::first();
            if ($model) {
                foreach ($images as $image) {
                    $photo = $model->addImage($image, 'products');
                    // Первое фото делаем featured
                    if ($image === reset($images)) {
                        $model->setFeaturedImage($photo);
                    }
                }
            }
        }

        // Создаем несколько фото без привязки
        // Image::factory()->count(15)->create();
    }
}
