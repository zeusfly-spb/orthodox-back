<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Upload;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Storage::disk('public')->deleteDirectory(Upload::UPLOADS_FOLDER_NAME);

        $files = [
            UploadedFile::fake()->image('photo1.jpg'),
            UploadedFile::fake()->image('photo2.jpg'),
            UploadedFile::fake()->create('document.pdf', 500),
        ];

        if (class_exists('App\Models\Entity\Entity')) {
            $model = \App\Models\Entity\Entity::query()->withoutGlobalScopes()->first();
            if ($model) {
                foreach ($files as $file) {
                    $model->storeUpload($file, 'avatars', ['collection' => 'avatars']);
                }
            }
        }

        if (class_exists('App\Models\Tour\Tour')) {
            $model = \App\Models\Tour\Tour::query()->withoutGlobalScopes()->first();
            if ($model) {
                foreach ($files as $file) {
                    $model->storeUpload($file, 'places', ['collection' => 'places']);
                }
            }
        }

        // Upload::factory()->count(10)->create();
    }
}
