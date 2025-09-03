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
        $date = $this->resource->datetime
            ? Carbon::parse($this->resource->datetime)->copy()->format('Y-m-d')
            : $this->resource->date;

        $time = $this->resource->time ?: ($date ? Carbon::parse($date)->copy()->format('H:i:s') : null);

        $dateEnd = $this->resource->relationLoaded('tour')
            ? Carbon::parse($date)->copy()->addDays($this->resource->tour->duration - 1)->format('Y-m-d')
            : null;

        return [
            // 'tour_id' => $this->resource->tour_id,
            'datetime' => $this->resource->datetime,
            'date' => $date,
            'time' => $time,
            // 'seats' => $this->resource->seats,
            'date_start' => $date,
            'date_end' => $dateEnd,
        ];
    }
}
