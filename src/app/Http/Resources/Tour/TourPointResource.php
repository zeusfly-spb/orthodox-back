<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\EntityResource;
use App\Http\Resources\Geo\GeoCoordinatesResource;
use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $tour_id
 * @property Entity $entity
 * @property string $title
 * @property string $description
 * @property string $address
 * @property string $time
 * @property string $date
 * @property int $order_column
 */
class TourPointResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hasEntity = $this->resource->relationLoaded('entity') && $this->resource->entity;

        return [
            'id' => $hasEntity ? $this->resource->entity->getAttribute('uuid') : $this->resource->getAttribute('uuid'),
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'address' => $this->resource->address,
            'time' => $this->resource->time,
            'date' => $this->resource->date,
            'location' => new GeoCoordinatesResource($this->whenLoaded('geoLocation')),
            'order_column' => $this->resource->order_column,
            'entity' => new EntityResource($this->whenLoaded('entity')),
        ];
    }
}
