<?php

use App\Models\Entity\Entity;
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
        Schema::create('counter_parties', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TourOperator::class)
                ->nullable()
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Entity::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('name', 350);
            $table->string('type')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->date('agreement_valid_from')->nullable();
            $table->date('agreement_valid_to')->nullable();
            $table->timestamps();
            $table->softDeletes();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['name', 'type', 'email', 'phone']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counter_parties');
    }
};
