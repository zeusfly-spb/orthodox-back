<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\BankAccountResource;
use App\Http\Resources\CounterParty\CounterPartyResource;
use App\Http\Resources\Geo\GeoCoordinatesResource;
use App\Http\Resources\LegalRequisiteResource;
use App\Http\Resources\User\UserResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property string $diocese
 * @property string $avatar
 * @property string|null $location
 * @property bool|null $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class TourOperatorResource extends JsonResource
{
    protected static array $countableFields = [
        'email',
        'phone',
        'description',
        'diocese',
        'avatar',
        'requisite',
        'accounts',
        'location',
    ];

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'type' => $this->resource->type,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'description' => $this->resource->description,
            'diocese' => $this->resource->diocese,
            'avatar' => $this->resource->avatar,
            'json_attributes' => $this->resource->json_attributes,
            'is_active' => $this->resource->is_active,
            'requisite' => new LegalRequisiteResource($this->whenLoaded('legalRequisite')),
            'accounts' => BankAccountResource::collection($this->whenLoaded('bankAccounts')),
            'location' => new GeoCoordinatesResource($this->whenLoaded('geoLocation')),
            'managers' => UserResource::collection($this->whenLoaded('managers')),
            'counterparties' => CounterPartyResource::collection($this->whenLoaded('counterparties')),
            'uploads' => $this->whenLoaded('uploads'),
            'images' => $this->whenLoaded('images'),
            'created_at' => $this->resource->created_at?->toDateTimeString(),
            'updated_at' => $this->resource->updated_at?->toDateTimeString(),
            'deleted_at' => $this->resource->deleted_at ? Carbon::parse($this->resource->deleted_at)->format('Y-m-d H:i:s') : null,
        ];

        $data['profile_filled'] = 100 - 10 * static::countNullFields($data);

        return $data;
    }

    /*
     * Count null fields
     */
    protected static function countNullFields(array $data): int
    {
        return collect($data)
            ->only(self::$countableFields)
            ->filter(fn ($value): bool => $value === null)
            ->count();
    }
}
