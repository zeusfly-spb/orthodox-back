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
        Schema::create('bank_accounts', function (Blueprint $table) {
            Schema::create('bank_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('account_holder');
                $table->string('account_number', 40);
                $table->string('bank_name')->index();
                $table->string('bank_bik', 20)->index();
                $table->string('correspondent_account', 40);
                $table->string('bank_inn', 20)->nullable()->index();
                $table->string('bank_kpp', 20)->nullable()->index();
                $table->string('bank_okpo', 20)->nullable();
                $table->string('bank_ogrn', 20)->nullable();
                $table->string('bank_swift', 20)->nullable();
                $table->string('bank_city')->nullable()->index();
                $table->string('bank_address', 350)->nullable();
                $table->boolean('is_default')->default(false);
                $table->string('currency', 3)->default('RUB');
                $table->text('description')->nullable();
                $table->morphs('accountable');
                $table->timestamps();
                $table->softDeletes();

                if (\DB::connection()->getName() !== 'sqlite') {
                    $table->fullText(['account_holder', 'bank_name', 'bank_city', 'bank_address']);
                }
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
