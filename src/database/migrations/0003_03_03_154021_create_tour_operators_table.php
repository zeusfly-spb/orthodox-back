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
            $table->string('avatar')->nullable();
            $table->string('diocese', 350)->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('settlement')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->nullableMorphs('ownerable');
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
        Schema::dropIfExists('tour_operators');
    }
};
