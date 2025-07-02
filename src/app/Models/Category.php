<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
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
        'parent_id',
        'description',
        'type',
    ];

    /**
     * {@inheritdoc}
     */
    protected $hidden = [
        'pivot',
    ];

    /**
     * {@inheritdoc}
     */
    protected $with = [
        'childrenCategories',
    ];

    public function categories(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function childrenCategories(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->with('categories');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    //    public function children()
    //    {
    //        return $this->hasMany(self::class, 'parent_id');
    //    }
    //
    //    public function allChildren()
    //    {
    //        return $this->children()->with('allChildren');
    //    }

}
