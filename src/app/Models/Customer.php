<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasJsonAttributes;
use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $firstname
 * @property string $lastname
 * @property string $patronymic
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $passport_serial_number
 * @property string|null $passport_series
 * @property string|null $passport_number
 * @property string|null $passport_issue_date
 * @property string|null $passport_unit_name
 * @property string|null $passport_unit_code
 * @property string|null $passport_birth_date
 * @property string|null $passport_birth_place
 * @property string|null $passport_address
 */
class Customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use HasTags;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'firstname',
        'lastname',
        'patronymic',
        'email',
        'phone',
        'json_attributes',
        'passport_serial_number',
        'passport_series',
        'passport_number',
        'passport_issue_date',
        'passport_unit_name',
        'passport_unit_code',
        'passport_birth_date',
        'passport_birth_place',
        'passport_address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'passport_serial_number',
        'passport_series',
        'passport_number',
        'passport_issue_date',
        'passport_unit_name',
        'passport_unit_code',
        'passport_birth_date',
        'passport_birth_place',
        'passport_address',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'json_attributes' => AsArrayObject::class,
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }
}
