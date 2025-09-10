<?php

use App\Models\Tour\Tour;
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
            $table->foreignIdFor(TourOperator::class)
                ->index()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(Tour::class, Tour::TEMPLATE_KEY)
                ->nullable()
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('title', 350);
            $table->string('route', 350)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('duration')->default(1)->index();
            // $table->decimal('price', 10, 2)->nullable()->index();
            $table->unsignedInteger('price')->nullable()->index();
            $table->unsignedInteger('seats')->nullable()->index();
            $table->date('date_start')->nullable()->index();
            $table->date('date_end')->nullable();
            $table->date('date')->nullable()->index();
            $table->time('time')->nullable();
            $table->unsignedInteger('day_count')->nullable()->index();
            $table->unsignedInteger('night_count')->nullable()->index();
            $table->string('travel_time')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->unsignedInteger('difficulty')->nullable();
            $table->unsignedInteger('comfort')->nullable();
            $table->jsonb('options')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_template')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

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
