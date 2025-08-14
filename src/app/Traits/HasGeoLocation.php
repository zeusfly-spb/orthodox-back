<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\GeoTypes;
use App\Models\Geo\GeoLocation;
use Clickbar\Magellan\Data\Geometries\Point;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use RuntimeException;
use Throwable;

trait HasGeoLocation
{
    public static function bootHasGeoLocation(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'geoLocation') && $model->geoLocation()->exists()
                && (! method_exists($model, 'isForceDeleting') || $model->isForceDeleting())
            ) {
                $model->geoLocation()->delete();
            }
        });
    }

    public function geoLocation(): MorphOne
    {
        return $this->morphOne(GeoLocation::class, GeoTypes::LOCATION_RELATION->value);
    }

    public function getGeoLocation(): ?Point
    {
        return $this->geoLocation?->coordinates;
    }

    public function storeGeoLocation(float $latitude, float $longitude, ?float $altitude = null, ?float $m = null): GeoLocation
    {
        if (empty($latitude) || empty($longitude)) {
            throw new RuntimeException('Location coordinates must not be empty');
        }

        try {
            $point = Point::makeGeodetic($latitude, $longitude, $altitude, $m);
            $location = $this->geoLocation()->updateOrCreate([], [
                'coordinates' => $point,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'altitude' => $altitude,
            ]);
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to store geo location coordinates: '.$e->getMessage(), $e->getCode(), $e);
        }

        return $location;
    }

    public function deleteGeoLocation(): int
    {
        return $this->geoLocation()->delete();
    }
}
