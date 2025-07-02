<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasJsonAttributes;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Upload extends Model
{
    /** @use HasFactory<\Database\Factories\UploadFactory> */
    use HasFactory;

    use HasJsonAttributes;

    public const string UPLOADS_FOLDER_NAME = 'uploads';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'filename',
        'original_name',
        'mime_type',
        'path',
        'disk',
        'size',
        'uploadable_type',
        'uploadable_id',
        'collection',
        'json_attributes',
        'order_column',
    ];

    protected $casts = [
        'json_attributes' => AsArrayObject::class,
    ];

    public function uploadable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return asset("storage/{$this->getAttribute('path')}");
    }

    public function getFullPathAttribute(): string
    {
        return storage_path("app/public/{$this->getAttribute('path')}");
    }
}
