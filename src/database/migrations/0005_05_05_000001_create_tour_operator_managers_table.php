<?php

use App\Models\TourOperator\TourOperator;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_operator_managers', function (Blueprint $table) {
            $table->foreignIdFor(User::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(TourOperator::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();

            $table->unique(['user_id', 'tour_operator_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_operator_managers');
    }
};
