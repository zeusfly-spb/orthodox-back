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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TourOperator::class)
                ->nullable()
                ->index()
                ->constrained()
                ->nullOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('patronymic')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->string('passport_series')->nullable()->index();
            $table->string('passport_number')->nullable();
            $table->string('passport_issue_date')->nullable();
            $table->string('passport_unit_name')->nullable();
            $table->string('passport_unit_code')->nullable();
            $table->string('passport_birth_date')->nullable();
            $table->string('passport_birth_place')->nullable();
            $table->string('passport_address')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('snils')->nullable();
            $table->nullableMorphs('ownerable');
            $table->timestamps();
            $table->softDeletes();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['lastname', 'firstname', 'patronymic', 'email', 'phone', 'passport_series', 'passport_number']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
