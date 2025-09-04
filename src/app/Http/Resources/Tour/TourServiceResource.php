<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\EntityResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int|float $price
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 */
class TourServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'entity' => new EntityResource($this->whenLoaded('entity')),
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ];
    }
}
