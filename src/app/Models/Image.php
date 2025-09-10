<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory;

    public const string IMAGE_FOLDER_NAME = 'images';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'filename',
        'original_name',
        'mime_type',
        'path',
        'disk',
        'size',
        'width',
        'height',
        'imageable_type',
        'imageable_id',
        'gallery',
        'metadata',
        'order_column',
        'is_featured',
    ];

    protected $casts = [
        'metadata' => AsArrayObject::class,
        'is_featured' => 'boolean',
    ];

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return asset("storage/{$this->getAttribute('path')}");
    }

    public function getThumbnailUrlAttribute(): string
    {
        return asset("storage/{$this->getThumbnailPath()}");
    }

    public function getFullPathAttribute(): string
    {
        return storage_path("app/public/{$this->getAttribute('path')}");
    }

    public function getThumbnailPath(): string
    {
        $pathinfo = pathinfo((string) $this->getAttribute('path'));

        return $pathinfo['dirname'].'/thumbs/'.$pathinfo['basename'];
    }

    public function getDimensionsAttribute(): string
    {
        return $this->width && $this->height
            ? "{$this->width}x{$this->height}"
            : 'Unknown';
    }
}
