<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Image>
 */
class ImageFactory extends Factory
{
    protected $model = Image::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Создаем менеджер изображений
        $manager = new ImageManager(new Driver());

        $file = UploadedFile::fake()->image('photo.jpg',
            $this->faker->numberBetween(800, 2000),
            $this->faker->numberBetween(600, 1500)
        );

        // Читаем изображение для получения размеров
        $image = $manager->read($file->getPathname());
        $width = $image->width();
        $height = $image->height();

        $path = $file->store('photos/factory', 'public');

        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'path' => $path,
            'disk' => 'public',
            'size' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'imageable_type' => null,
            'imageable_id' => null,
            'gallery' => $this->faker->randomElement(['default', 'products', 'gallery', 'portfolio']),
            'metadata' => ['exif' => $image->exif()],
            'order_column' => $this->faker->randomNumber(),
            'is_featured' => $this->faker->boolean(20),
        ];
    }

    public function forModel($model): Factory|self
    {
        return $this->state(function (array $attributes) use ($model) {
            return [
                'imageable_type' => get_class($model),
                'imageable_id' => $model->id,
            ];
        });
    }

    public function featured(): Factory|self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_featured' => true,
            ];
        });
    }

    public function withGallery($gallery): Factory|self
    {
        return $this->state(function (array $attributes) use ($gallery) {
            return [
                'gallery' => $gallery,
            ];
        });
    }
}
