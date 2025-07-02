<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Upload;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Upload>
 */
class UploadFactory extends Factory
{
    protected $model = Upload::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $path = $file->store('uploads/factory', 'public');

        return [
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'disk' => 'public',
            'size' => $file->getSize(),
            'uploadable_type' => null,
            'uploadable_id' => null,
            'collection' => $this->faker->randomElement(['default', 'gallery', 'documents']),
            'json_attributes' => [],
            'order_column' => $this->faker->randomNumber(),
        ];
    }

    public function forModel($model): Factory|self
    {
        return $this->state(function (array $attributes) use ($model) {
            $json = $model->setJsonDataKey('uploadable_type', $model->uploadable_type);

            return [
                'uploadable_type' => get_class($model),
                'uploadable_id' => $model->id,
                'json_attributes' => $model->setJsonDataAttribute($json),
            ];
        });
    }

    public function image(): Factory|self
    {
        return $this->state(function (array $attributes) {
            $file = UploadedFile::fake()->image('image.jpg');
            $path = $file->store('uploads/factory', 'public');

            return [
                'filename' => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'path' => $path,
                'size' => $file->getSize(),
            ];
        });
    }

    public function document(): Factory|self
    {
        return $this->state(function (array $attributes) {
            $file = UploadedFile::fake()->create('document.pdf', 500);
            $path = $file->store('uploads/factory', 'public');

            return [
                'filename' => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'path' => $path,
                'size' => $file->getSize(),
            ];
        });
    }
}
