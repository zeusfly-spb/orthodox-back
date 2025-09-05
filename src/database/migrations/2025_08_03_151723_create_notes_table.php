<?php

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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TourOperator::class)
                ->nullable()
                ->index()
                ->constrained()
                ->nullOnDelete();
            $table->string('title')->nullable();
            $table->text('content');
            $table->string('type')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_private')->default(false);
            $table->morphs('noteable');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
