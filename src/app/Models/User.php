<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\JwtTokenAuthenticatable;
use App\Models\TourOperator\TourOperator;
use App\Models\TourOperator\TourOperatorManager;
use App\Notifications\Auth\ResetPasswordNotification;
use App\Notifications\Auth\TwoFactorCodeVerificationNotification;
use App\Traits\HasJsonAttributes;
use App\Traits\HasUuid;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string $full_name
 * @property string|null $phone
 * @property bool $is_active
 * @property-read TourOperator|null $tourOperator
 */
class User extends Authenticatable implements JWTSubject, JwtTokenAuthenticatable, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use HasJsonAttributes;
    use HasRoles;
    use HasUuid;
    use Notifiable;
    use SoftDeletes;

    public const string IDENTITY_KEY = 'email';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'full_name',
        'phone',
        'email',
        'password',
        'is_active',
        'json_attributes',
        'tour_operator_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'tour_operator_id',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        'roles',
    ];

    public static function getIdentityKey(): string
    {
        return static::IDENTITY_KEY;
    }

    public static function findForJwt($id): ?static
    {
        return self::query()->find($id);
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array<string, string>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'sub' => $this->getKey(),
            'type' => $this->getJwtType(),
        ];
    }

    /**
     * Return a jwt authenticatable type
     */
    public function getJwtType(): string
    {
        return Str::lower(class_basename($this));
    }

    /**
     * Custom reset password notification method
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Custom send email verification method
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new TwoFactorCodeVerificationNotification());
    }

    /**
     * Get all the Tour Operators the user belongs to.
     */
    public function tourOperators(): BelongsToMany
    {
        return $this->belongsToMany(TourOperator::class, TourOperatorManager::TABLE_NAME)
            ->using(TourOperatorManager::class);
    }

    /**
     * Get the current Tour Operator of the user's context.
     */
    public function tourOperator(): BelongsTo
    {
        return $this->belongsTo(TourOperator::class);
    }

    /**
     * Get the current Tour Operator id.
     */
    public function currentTourOperatorKey(): ?int
    {
        return $this->getAttribute('tour_operator_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'json_attributes' => AsArrayObject::class,
        ];
    }
}
