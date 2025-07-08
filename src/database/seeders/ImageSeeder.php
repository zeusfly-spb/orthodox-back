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
        Storage::disk('public')->deleteDirectory(Image::IMAGE_FOLDER_NAME);

        $images = [
            UploadedFile::fake()->image('nature.jpg', 1920, 1080),
            UploadedFile::fake()->image('portrait.jpg', 1080, 1920),
            UploadedFile::fake()->image('square.jpg', 800, 800),
        ];

        if (class_exists('App\Models\Entity\Entity')) {
            $model = \App\Models\Entity\Entity::query()->withoutGlobalScopes()->first();
            if ($model) {
                foreach ($images as $image) {
                    $photo = $model->addImage($image, 'photos');
                    // Первое фото делаем featured
                    if ($image === reset($images)) {
                        $model->setFeaturedImage($photo);
                    }
                }
            }
        }

        if (class_exists('App\Models\Tour\Tour')) {
            $model = \App\Models\Tour\Tour::query()->withoutGlobalScopes()->first();
            if ($model) {
                foreach ($images as $image) {
                    $photo = $model->addImage($image, 'places');
                    // Первое фото делаем featured
                    if ($image === reset($images)) {
                        $model->setFeaturedImage($photo);
                    }
                }
            }
        }

        // Image::factory()->count(15)->create();
    }
}
