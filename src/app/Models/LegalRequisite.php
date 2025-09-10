<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasJsonAttributes;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalRequisite extends Model
{
    /** @use HasFactory<\Database\Factories\LegalRequisiteFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'description',
        'json_attributes',
        'legal_name',
        'opf_short',
        'inn',
        'ogrn',
        'ogrn_date',
        'kpp',
        'okpo',
        'legal_address',
        'real_address',
        'postal_address',
        'email',
        'phone',
    ];

    public function requisitable(): MorphTo
    {
        return $this->morphTo();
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
