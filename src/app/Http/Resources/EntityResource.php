<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Http\Resources\Geo\GeoCoordinatesResource;
use App\Http\Resources\Traits\FormatTaxonomiesTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $title
 * @property string $type
 * @property string|null $email
 * @property string|null $phone
 * @property string $description
 * @property string|null $location
 * @property int|null $seats
 * @property bool|null $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class EntityResource extends JsonResource
{
    use FormatTaxonomiesTrait;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'type' => $this->resource->type,
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'description' => $this->resource->description,
            'seats' => $this->resource->seats,
            'json_attributes' => $this->resource->json_attributes,
            'is_active' => $this->resource->is_active,
            // 'taxonomies' => TaxonomyResource::collection($this->whenLoaded('taxonomies')),
            'entityType' => data_get($this->formatTaxonomies(), 'entityType'),
            'tags' => data_get($this->formatTaxonomies(), 'tag'),
            'requisite' => new LegalRequisiteResource($this->whenLoaded('legalRequisite')),
            'accounts' => BankAccountResource::collection($this->whenLoaded('bankAccounts')),
            'location' => new GeoCoordinatesResource($this->whenLoaded('geoLocation')),
            'area' => new GeoCoordinatesResource($this->whenLoaded('geoArea')),
            'uploads' => $this->whenLoaded('uploads'),
            'images' => $this->whenLoaded('images'),
            'created_at' => Carbon::parse($this->resource->created_at)->format('Y-m-d'),
            'updated_at' => Carbon::parse($this->resource->updated_at)->format('Y-m-d'),
            'deleted_at' => $this->resource->deleted_at ? Carbon::parse($this->deleted_at)->format('Y-m-d H:i:s') : null,
        ];
    }
}
