<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\GeoTypes;
use App\Models\Geo\GeoArea;
use Clickbar\Magellan\Data\Geometries\Geometry;
use Clickbar\Magellan\Data\Geometries\LineString;
use Clickbar\Magellan\Data\Geometries\Point;
use Clickbar\Magellan\Data\Geometries\Polygon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use RuntimeException;
use Throwable;

trait HasGeoArea
{
    public static function bootHasGeoArea(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'geoArea') && $model->geoArea()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->geoArea()->delete();
            }
        });
    }

    public function geoArea(): MorphOne
    {
        return $this->morphOne(GeoArea::class, GeoTypes::AREA_RELATION->value);
    }

    public function getGeoArea(): ?Geometry
    {
        return $this->geoArea?->coordinates;
    }

    public function storeGeoArea(array $coordinates): GeoArea
    {
        if ($coordinates === []) {
            throw new RuntimeException('Area coordinates must not be empty');
        }
        try {
            $points = array_map(fn (array $coordinate): Point => Point::makeGeodetic($coordinate[0], $coordinate[1]), $coordinates);
            $polygon = Polygon::make([LineString::make($points)]);
            $geoArea = $this->geoArea()->updateOrCreate([], [
                'points' => $coordinates,
                'coordinates' => $polygon,
            ]);
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to store geo area coordinates: '.$e->getMessage(), $e->getCode(), $e);
        }

        return $geoArea;
    }

    public function deleteGeoArea(): int
    {
        return $this->geoArea()->delete();
    }
}
