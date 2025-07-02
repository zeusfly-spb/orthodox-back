<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasJsonAttributes;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourOperator extends Model
{
    /** @use HasFactory<\Database\Factories\TourOperatorFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use HasUuid;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public $fillable = [
        'name',
        'description',
        'type',
        'inn',
        'ogrn',
        'kpp',
        'okpo',
        'email',
        'phone',
        'legal_address',
        'real_address',
        'json_attributes',
        'is_active',
    ];

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, TourOperatorManager::TABLE_NAME)
            ->using(TourOperatorManager::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'json_attributes' => AsArrayObject::class,
        ];
    }
}
