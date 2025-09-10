<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\EntityResource;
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
class TourEntityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order_column' => $this->resource->order_column,
            'entity' => new EntityResource($this->whenLoaded('entity')),
        ];
    }
}
