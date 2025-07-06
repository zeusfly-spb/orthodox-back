<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $tour_id
 * @property string $title
 * @property string $description
 * @property int $order_column
 */
class TourDayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // 'tour_id' => $this->tour_id,
            'title' => $this->resource->title,
            'description' => $this->resource->description,
            'images' => $this->whenLoaded('images'),
            'order_column' => $this->resource->order_column,
        ];
    }
}
