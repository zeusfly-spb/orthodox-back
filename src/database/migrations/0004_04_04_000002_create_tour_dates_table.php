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
            $table->string('title')->nullable();
            $table->date('date')->index();
            $table->unsignedInteger('seats')->nullable();

            $table->primary(['tour_id', 'date']);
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
