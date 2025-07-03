<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\Customer\CustomerResource;
use App\Models\Tour\TourDate;
use App\Models\Tour\TourDay;
use App\Models\Tour\TourPoint;
use App\Models\Tour\TourService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $title
 * @property string $route
 * @property string $description
 * @property int $duration
 * @property int|float $price
 * @property int $seats
 * @property TourService[] $services
 * @property TourDate[] $dates
 * @property TourDay[] $days
 * @property TourPoint[] $points
 * @property int $tour_type_id
 * @property int $tour_transport_id
 * @property int $tour_category_id
 * @property int $tour_status_id
 * @property bool $is_active
 * @property string $ownerable_type
 * @property int $ownerable_id
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class TourResource extends JsonResource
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
            'title' => $this->resource->title,
            'route' => $this->resource->route,
            'description' => $this->resource->description,
            'duration' => $this->resource->duration,
            'price' => $this->resource->price,
            'seats' => $this->resource->seats,
            'tour_type' => $this->whenLoaded('tour_type'),
            'tour_transport' => $this->whenLoaded('tour_transport'),
            'tour_category' => $this->whenLoaded('tour_category'),
            'tour_status' => $this->whenLoaded('tour_status'),
            'services' => TourServiceResource::collection($this->whenLoaded('services')),
            'dates' => TourDateResource::collection($this->whenLoaded('dates')),
            'days' => TourDayResource::collection($this->whenLoaded('days')),
            'points' => TourPointResource::collection($this->whenLoaded('points')),
            'bookings' => TourBookingResource::collection($this->whenLoaded('bookings')),
            // 'customers' => CustomerResource::collection($this->whenLoaded('customers')),
            'images' => $this->whenLoaded('images'),
            'uploads' => $this->whenLoaded('uploads'),
            'is_active' => $this->resource->is_active,
            // 'ownerable_type' => $this->resource->ownerable_type,
            // 'ownerable_id' => $this->resource->ownerable_id,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
