<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use App\Http\Resources\NoteResource;
use App\Http\Resources\TaxonomyResource;
use App\Http\Resources\Traits\FormatTaxonomiesTrait;
use App\Models\Tour\TourDate;
use App\Models\Tour\TourDay;
use App\Models\Tour\TourPoint;
use App\Models\Tour\TourService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property int $template_id
 * @property string $title
 * @property string $route
 * @property string $description
 * @property int $duration
 * @property int|float $price
 * @property int $seats
 * @property int $date
 * @property int $time
 * @property int $day_count
 * @property int $night_count
 * @property int $difficulty
 * @property int $comfort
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
    use FormatTaxonomiesTrait;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $resourceAttributes = $this->resource->getAllInheritedAttributes();

        $resourceDateStart = data_get($resourceAttributes, 'date_start');
        $dateStart = $resourceDateStart ?: data_get($resourceAttributes, 'date');

        $resourceDuration = data_get($resourceAttributes, 'duration');
        $dateEnd = $resourceDuration && $dateStart
            ? Carbon::parse($dateStart)->copy()->addDays($resourceDuration - 1)->format('Y-m-d')
            : null;

        return [
            'id' => $this->resource->id,
            'template_id' => $this->resource->template_id,
            // 'parent' => new TourTemplateResource($this->whenLoaded('parent')),
            'title' => data_get($resourceAttributes, 'title'),
            'route' => data_get($resourceAttributes, 'route'),
            'description' => data_get($resourceAttributes, 'description'),
            'duration' => data_get($resourceAttributes, 'duration'),
            'price' => data_get($resourceAttributes, 'price'),
            'seats' => data_get($resourceAttributes, 'seats'),
            'date' => data_get($resourceAttributes, 'date'),
            'date_start' => $dateStart,
            'date_end' => $dateEnd,
            'time' => data_get($resourceAttributes, 'time'),
            'day_count' => data_get($resourceAttributes, 'day_count'),
            'night_count' => data_get($resourceAttributes, 'night_count'),
            'travel_time' => data_get($resourceAttributes, 'travel_time'),
            'country' => data_get($resourceAttributes, 'country'),
            'city' => data_get($resourceAttributes, 'city'),
            'difficulty' => data_get($resourceAttributes, 'difficulty'),
            'comfort' => data_get($resourceAttributes, 'comfort'),
            // 'options' => $this->resource->options,
            // 'json_attributes' => $this->resource->json_attributes,
            'customers_count' => $this->whenCounted('customers'),
            // 'taxonomies' => TaxonomyResource::collection($this->whenLoaded('taxonomies')),
            ...$this->formatTaxonomies(),
            // 'dates' => TourDateResource::collection($this->whenLoaded('dates')),
            'days' => TourDayResource::collection($this->whenLoaded('days')),
            'notes' => NoteResource::collection($this->whenLoaded('notes')),
            'services' => TourServiceResource::collection($this->whenLoaded('services')),
            'points' => TourPointResource::collection($this->whenLoaded('points')),
            'entities' => TourEntityResource::collection($this->whenLoaded('entities')),
            'bookings' => TourBookingResource::collection($this->whenLoaded('bookings')),
            'images' => $this->whenLoaded('images'),
            'uploads' => $this->whenLoaded('uploads'),
            'is_template' => $this->resource->is_template,
            'is_active' => $this->resource->is_active,
            'created_at' => Carbon::parse($this->resource->created_at)->format('Y-m-d'),
            'updated_at' => Carbon::parse($this->resource->updated_at)->format('Y-m-d'),
        ];
    }
}
