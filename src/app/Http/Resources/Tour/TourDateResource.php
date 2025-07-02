<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $tour_id
 * @property string $date
 * @property ?int $seats
 */
class TourDateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // 'tour_id' => $this->resource->tour_id,
            'date' => $this->resource->date,
            // 'seats' => $this->resource->seats,
        ];
    }
}
