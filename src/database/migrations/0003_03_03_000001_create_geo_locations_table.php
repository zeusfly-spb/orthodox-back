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
        Schema::create('geo_locations', function (Blueprint $table) {
            $table->id();
            $table->morphs(GeoTypes::LOCATION_RELATION->value);
            $table->float('latitude')->nullable();
            $table->float('longitude')->nullable();
            $table->float('altitude')->nullable();

            if (config('database.default') === 'pgsql') {
                $table->geography('coordinates', subtype: 'point', srid: 4326);
            } else {
                $table->geometry('coordinates', subtype: 'point', srid: 4326);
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
        Schema::dropIfExists('geo_locations');
    }
};
