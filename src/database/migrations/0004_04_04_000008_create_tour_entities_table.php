<?php

use App\Models\Entity\Entity;
use App\Models\Tour\Tour;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_entities', function (Blueprint $table) {
            $table->foreignIdFor(Tour::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Entity::class)
                ->constrained()
                ->nullOnDelete();
            $table->jsonb('json_attributes')->nullable();
            $table->unsignedInteger('order_column')->default(0);

            $table->primary(['tour_id', 'entity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_entities');
    }
};
