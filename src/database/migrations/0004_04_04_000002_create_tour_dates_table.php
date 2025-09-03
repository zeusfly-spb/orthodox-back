<?php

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
        Schema::create('tour_dates', function (Blueprint $table) {
            $table->foreignIdFor(Tour::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->date('date')->nullable()->index();
            $table->time('time')->nullable();
            $table->dateTime('datetime')->index();
            $table->unsignedInteger('seats')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();

            $table->primary(['tour_id', 'datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_dates');
    }
};
