<?php

use App\Models\Tour\TourCategory;
use App\Models\Tour\TourStatus;
use App\Models\Tour\TourTransport;
use App\Models\Tour\TourType;
use App\Models\TourOperator\TourOperator;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable();
            $table->string('title', 350);
            $table->string('route', 350)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('duration')->nullable()->index();
            // $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('price')->nullable()->index();
            $table->unsignedInteger('seats')->nullable()->index();
            $table->date('date')->nullable()->index();
            $table->time('time')->nullable();
            $table->unsignedInteger('day_count')->nullable()->index();
            $table->unsignedInteger('night_count')->nullable()->index();
            $table->foreignIdFor(TourOperator::class)
                ->index()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(TourType::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(TourTransport::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(TourCategory::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(TourStatus::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->jsonb('options')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['title', 'route', 'description']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
