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
        Schema::create('tour_days', function (Blueprint $table) {
            $table->foreignIdFor(Tour::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date')->index()->nullable();
            $table->unsignedInteger('order_column')->nullable();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['description', 'title']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_days');
    }
};
