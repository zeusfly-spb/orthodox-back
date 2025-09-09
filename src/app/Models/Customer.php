<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Scopes\BelongsToTourOperatorScope;
use App\Models\TourOperator\TourOperator;
use App\Traits\HasGallery;
use App\Traits\HasJsonAttributes;
use App\Traits\HasTourOperator;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\Customer
 *
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string $patronymic
 * @property string|null $gender
 * @property string|null $snils
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $passport_series
 * @property string|null $passport_number
 * @property string|null $passport_issue_date
 * @property string|null $passport_unit_name
 * @property string|null $passport_unit_code
 * @property string|null $passport_birth_date
 * @property string|null $passport_birth_place
 * @property string|null $passport_address
 * @property string $description
 * @property-read TourOperator|null $tourOperator
 */
#[ScopedBy([BelongsToTourOperatorScope::class])]
class Customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

    use HasGallery;
    use HasJsonAttributes;
    use HasTourOperator;
    use HasUploads;
    use HasUuid;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'patronymic',
        'email',
        'phone',
        'description',
        'json_attributes',
        'passport_series',
        'passport_number',
        'passport_issue_date',
        'passport_unit_name',
        'passport_unit_code',
        'passport_birth_date',
        'passport_birth_place',
        'passport_address',
        'gender',
        'snils',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'passport_series',
        'passport_number',
        'passport_issue_date',
        'passport_unit_name',
        'passport_unit_code',
        'passport_birth_date',
        'passport_birth_place',
        'passport_address',
        'snils',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'json_attributes' => AsArrayObject::class,
    ];

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class)->withTimestamps();
    }

    public function tourOperator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }
}
