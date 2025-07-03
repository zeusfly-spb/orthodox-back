<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Http\Resources\Geo\GeoCoordinatesResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $inn
 * @property string|null $ogrn
 * @property string|null $kpp
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property string|null $legal_address
 * @property string|null $real_address
 * @property string|null $location
 * @property int|null $seats
 * @property bool|null $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class EntityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'type' => $this->resource->type,
            'inn' => $this->resource->inn,
            'ogrn' => $this->resource->ogrn,
            'kpp' => $this->resource->kpp,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'description' => $this->resource->description,
            'legal_address' => $this->resource->legal_address,
            'real_address' => $this->resource->real_address,
            'seats' => $this->resource->seats,
            'json_attributes' => $this->resource->json_attributes,
            'is_active' => $this->resource->is_active,
            'location' => new GeoCoordinatesResource($this->whenLoaded('geoLocation')),
            'area' => new GeoCoordinatesResource($this->whenLoaded('geoArea')),
            'categories' => $this->whenLoaded('categories'),
            'uploads' => $this->whenLoaded('uploads'),
            'images' => $this->whenLoaded('images'),
            'created_at' => $this->resource->created_at?->toDateTimeString(),
            'updated_at' => $this->resource->updated_at?->toDateTimeString(),
            'deleted_at' => $this->resource->deleted_at ? Carbon::parse($this->resource->deleted_at)->format('Y-m-d H:i:s') : null,
        ];
    }
}
