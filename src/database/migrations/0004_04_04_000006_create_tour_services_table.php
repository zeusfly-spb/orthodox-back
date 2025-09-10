<?php

use App\Enums\TourServiceTypes;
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
        Schema::create('tour_services', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Tour::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Entity::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('title', 350);
            $table->text('description')->nullable();
            $table->string('type')
                ->default(TourServiceTypes::TOUR_SERVICE_EXTRA_TYPE);
            $table->jsonb('json_attributes')->nullable();
            // $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('price')->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('order_column')->default(0);

            $table->index(['tour_id', 'type']);

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['title']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_services');
    }
};
