<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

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
            'tourType' => data_get($this->formatTaxonomies(), 'tourType'), // $this->whenLoaded('tourType'),
            'tourTransport' => data_get($this->formatTaxonomies(), 'tourTransport'), // $this->whenLoaded('tourTransport'),
            'tourCategory' => data_get($this->formatTaxonomies(), 'tourCategory'), // $this->whenLoaded('tourCategory'),
            'tourStatus' => data_get($this->formatTaxonomies(), 'tourStatus'), // $this->whenLoaded('tourStatus'),
            'services' => TourServiceResource::collection($this->whenLoaded('services')),
            'dates' => TourDateResource::collection($this->whenLoaded('dates')),
            'days' => TourDayResource::collection($this->whenLoaded('days')),
            'points' => TourPointResource::collection($this->whenLoaded('points')),
            'bookings' => TourBookingResource::collection($this->whenLoaded('bookings')),
            'images' => $this->whenLoaded('images'),
            'uploads' => $this->whenLoaded('uploads'),
            'is_active' => $this->resource->is_active,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }

    public function formatTaxonomies(): array
    {
        foreach ($this->whenLoaded('taxonomies') ?? [] as $item) {
            if (! empty($item['type'])) {
                $formattedTaxonomies[$item['type']] = [
                    'id' => $item['id'] ?? null,
                    'title' => $item['title'] ?? null,
                    'slug' => $item['slug'] ?? null,
                    'description' => $item['description'] ?? null,
                    'meta' => $item['meta'] ?? null,
                    // 'type' => $item['type'],
                ];
            }
        }

        return $formattedTaxonomies ?? [];
    }
}
