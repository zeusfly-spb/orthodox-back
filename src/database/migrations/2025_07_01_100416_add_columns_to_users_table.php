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
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->string('name')->nullable()->change();

            $table->after('name', function ($table) {
                $table->string('full_name')->nullable();
                $table->string('phone')->nullable();
                $table->timestamp('phone_verified_at')->nullable();
                $table->string('avatar')->nullable();
                $table->jsonb('settings')->nullable();
                $table->jsonb('json_attributes')->nullable();
            });

            $table->foreignIdFor(TourOperator::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->boolean('is_active')->default(true)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('uuid');
            $table->string('name')->change();
            $table->dropColumn('full_name');
            $table->dropColumn('phone');
            $table->dropColumn('phone_verified_at');
            $table->dropColumn('is_active');
            $table->dropColumn('avatar');
            $table->dropColumn('settings');
            $table->dropColumn('json_attributes');
        });
    }
};
