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
        Schema::table(config('taxonomy.table_names.taxonomies'), function (Blueprint $table) {
            $table->after('id', function ($table) {
                $table->foreignIdFor(TourOperator::class)
                    ->nullable()
                    ->index()
                    ->constrained()
                    ->cascadeOnDelete();
            });

            $table->string('title')->nullable()->after('name');

            $table->index(['parent_id']);
            // Composite unique constraint slug & type
            $table->dropUnique(['slug', 'type']);
            $table->unique(['slug', 'type', 'tour_operator_id']);
            // Composite index for type, lft, & rgt
            $table->dropIndex(['type', 'lft', 'rgt']);
            $table->index(['type', 'lft', 'rgt', 'tour_operator_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(config('taxonomy.table_names.taxonomies'), function (Blueprint $table) {
            $table->dropColumn('tour_operator_id');
            $table->dropColumn('title');
            // $table->dropIndex(['parent_id']);
            // Composite unique constraint slug & type
            $table->unique(['slug', 'type']);
            // Composite index for type, lft, & rgt
            $table->index(['type', 'lft', 'rgt']);
        });
    }
};
