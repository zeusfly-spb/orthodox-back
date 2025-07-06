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
        Schema::create('legal_entity_requisites', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('type')->nullable();
            $table->string('description', 500)->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->string('legal_name', 350);
            $table->string('opf_short', 10)->nullable();
            $table->string('inn', 20)->nullable();
            $table->string('ogrn', 20)->nullable();
            $table->date('ogrn_date')->nullable();
            $table->string('kpp', 20)->nullable();
            $table->string('okpo', 20)->nullable();
            $table->string('legal_address')->nullable();
            $table->string('real_address')->nullable();
            $table->string('postal_address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->morphs('requisitable');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['requisitable_id', 'requisitable_type']);

            if (\DB::connection()->getName() !== 'sqlite') {
                $table->fullText(['legal_name', 'legal_address', 'inn', 'ogrn', 'email', 'phone']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_entity_requisites');
    }
};
