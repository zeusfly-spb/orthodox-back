<?php

use App\Enums\PaymentStatuses;
use App\Models\Customer;
use App\Models\Tour\Tour;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\BookingStatuses;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable();
            $table->foreignIdFor(Tour::class)
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->string('status')
                ->default(BookingStatuses::PENDING_STATUS)
                ->index();
            $table->string('payment_status')
                ->default(PaymentStatuses::PENDING_STATUS)
                ->index();
            $table->text('description')->nullable();
            $table->jsonb('json_attributes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_reservations');
    }
};
