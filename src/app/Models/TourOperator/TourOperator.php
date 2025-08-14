<?php

declare(strict_types=1);

namespace App\Models\TourOperator;

use App\Models\CounterParty;
use App\Models\Entity\Entity;
use App\Models\Tour\Tour;
use App\Models\User;
use App\Traits\HasBankAccounts;
use App\Traits\HasGallery;
use App\Traits\HasGeoLocation;
use App\Traits\HasJsonAttributes;
use App\Traits\HasLegalRequisite;
use App\Traits\HasUploads;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TourOperator
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $diocese
 * @property string $country
 * @property string $region
 * @property string $city
 * @property string $settlement
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property array $json_attributes
 * @property bool|null $is_active
 * @property-read Collection $managers
 */
class TourOperator extends Model
{
    use HasBankAccounts;

    /** @use HasFactory<\Database\Factories\TourOperator\TourOperatorFactory> */
    use HasFactory;

    use HasGallery;
    use HasGeoLocation;
    use HasJsonAttributes;
    use HasLegalRequisite;
    use HasUploads;
    use HasUuid;
    use SoftDeletes;

    public const array RELATIONS = [
        'legalRequisite',
        'bankAccounts',
        'managers',
        'uploads',
    ];

    public const array REQUEST_EXCEPTS = [
        'requisites',
        'latitude',
        'longitude',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public $fillable = [
        'name',
        'type',
        'avatar',
        'diocese',
        'country',
        'region',
        'city',
        'settlement',
        'email',
        'phone',
        'description',
        'json_attributes',
        'is_active',
    ];

    /**
     * Always return model with listed relations
     *
     * @var list<string>
     */
    protected $with = [
        'geoLocation',
    ];

    /**
     * All Tour Operator tours
     */
    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }

    /**
     * All Tour Operator entities
     */
    public function entities(): HasMany
    {
        return $this->hasMany(Entity::class);
    }

    /**
     * All ContrAgents of Tour Operator
     */
    public function counterparties(): HasMany
    {
        return $this->hasMany(CounterParty::class);
    }

    /**
     * Get all the users that belong to the Tour Operator.
     */
    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, TourOperatorManager::TABLE_NAME)
            ->using(TourOperatorManager::class);
    }

    /**
     * Determine if the given user belongs to the Tour Operator.
     */
    public function hasManager(User $user): bool
    {
        return $this->managers->contains($user);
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
