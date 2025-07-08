<?php

use App\Enums\GeoTypes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('geo_areas', function (Blueprint $table) {
            $table->id();
            $table->morphs(GeoTypes::AREA_RELATION->value);
            $table->jsonb('points')->nullable();

            if (config('database.default') === 'pgsql') {
                $table->geography('coordinates', subtype: 'polygon', srid: 4326);
            } else {
                $table->geometry('coordinates', subtype: 'polygon', srid: 4326);
            }

            $table->jsonb('json_attributes')->nullable();

            if (config('database.default') === 'pgsql' || config('database.default') === 'mysql') {
                $table->spatialIndex('coordinates');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('geo_areas');
    }
};
