<?php

declare(strict_types=1);

namespace App\Http\Resources\Tour;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $status
 * @property string $description
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 */
class TourBookingResource extends JsonResource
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
            'status' => $this->resource->status,
            'description' => $this->resource->description,
            'customer' => $this->whenLoaded('customer'),
            'tour' => $this->whenLoaded('tour'),
            'created_at' => Carbon::parse($this->resource->created_at)->format('Y-m-d'),
        ];
    }
}
