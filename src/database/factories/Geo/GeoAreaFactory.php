<?php

declare(strict_types=1);

namespace Database\Factories\Geo;

use App\Models\Geo\GeoArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Geo\GeoArea>
 */
class GeoAreaFactory extends Factory
{
    protected $model = GeoArea::class;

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
