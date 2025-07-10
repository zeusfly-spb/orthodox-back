<?php

use App\Models\Entity\EntityType;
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
        Schema::create('entities', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TourOperator::class)
                ->nullable()
                ->index()
                ->constrained()
                ->nullOnDelete();
            $table->foreignIdFor(EntityType::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignId('taxonomy_id')
                ->nullable()
                ->constrained(config('taxonomy.table_names.taxonomies'))
                ->nullOnDelete();
            $table->uuid('uuid')->nullable();
            $table->string('title', 350);
            $table->string('type')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('seats')->nullable();
            $table->date('agreement_valid_from')->nullable();
            $table->date('agreement_valid_to')->nullable();
            $table->nullableMorphs('ownerable');
            $table->timestamps();
            $table->softDeletes();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['title', 'type', 'email', 'phone']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entities');
    }
};
