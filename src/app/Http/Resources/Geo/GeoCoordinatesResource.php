<?php

declare(strict_types=1);

namespace App\Http\Resources\Geo;

use Clickbar\Magellan\Data\Geometries\Point;
use Clickbar\Magellan\Data\Geometries\Polygon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property Point|Polygon $coordinates
 */
class GeoCoordinatesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->coordinates?->jsonSerialize();
    }
}
