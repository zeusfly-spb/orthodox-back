<?php

declare(strict_types=1);

namespace Database\Factories\Geo;

use App\Models\Geo\GeoLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Geo\GeoLocation>
 */
class GeoLocationFactory extends Factory
{
    protected $model = GeoLocation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
