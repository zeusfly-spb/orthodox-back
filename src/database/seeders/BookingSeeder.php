<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\BookingStatuses;
use App\Enums\PaymentStatuses;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Tour\Tour;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = Tour::instances()->withoutGlobalScopes()->get();

        foreach ($tours as $tour) {
            $bookingCount = rand(2, 5);

            for ($i = 0; $i < $bookingCount; $i++) {
                $customers = Customer::query()->withoutGlobalScopes()->where('tour_operator_id', $tour->getAttribute('tour_operator_id'))->get();

                if ($customers->isEmpty()) {
                    continue;
                }

                $booking = Booking::query()->create([
                    'tour_id' => $tour->getKey(),
                    'status' => [BookingStatuses::PENDING_STATUS, BookingStatuses::CONFIRMED_STATUS][rand(0, 1)],
                    'payment_status' => [PaymentStatuses::PENDING_STATUS, PaymentStatuses::PAID_STATUS][rand(0, 1)],
                ]);

                // Attach 1-2 random customers to each booking
                $selectedCustomers = $customers->random(rand(1, 2));
                $booking->customers()->attach($selectedCustomers);
            }
        }
    }
}
