<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_operators', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable();
            $table->string('name', 350);
            $table->string('type')->nullable();
            $table->string('inn', 20)->nullable()->unique();
            $table->string('ogrn', 20)->nullable();
            $table->string('kpp', 20)->nullable();
            $table->string('okpo', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('legal_address')->nullable();
            $table->string('real_address')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->nullableMorphs('ownerable');
            $table->timestamps();
            $table->softDeletes();

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['name', 'type', 'inn', 'ogrn', 'kpp', 'okpo', 'email', 'phone', 'legal_address', 'real_address']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_operators');
    }
};
