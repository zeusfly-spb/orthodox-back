<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use Carbon\Carbon;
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
        $dateEnd = $this->resource->relationLoaded('tour')
            ? Carbon::parse($this->resource->date)->copy()->addDays($this->resource->tour->duration - 1)->format('Y-m-d')
            : null;

        return [
            // 'tour_id' => $this->resource->tour_id,
            'date' => $this->resource->date,
            'date_start' => $this->resource->date,
            'date_end' => $dateEnd,
            // 'seats' => $this->resource->seats,
        ];
    }
}
