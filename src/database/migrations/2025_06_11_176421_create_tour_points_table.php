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
        Schema::create('tour_points', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Tour::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Entity::class)
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->time('time')->nullable();
            $table->date('date')->index()->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->unsignedInteger('order_column')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_points');
    }
};
