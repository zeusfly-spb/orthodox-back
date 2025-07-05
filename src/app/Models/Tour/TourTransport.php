<?php

declare(strict_types=1);

namespace App\Models\Tour;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourTransport extends Model
{
    /** @use HasFactory<\Database\Factories\Tour\TourTransportFactory> */
    use HasFactory;

    use HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'is_active',
    ];
}
