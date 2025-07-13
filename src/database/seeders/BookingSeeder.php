<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\BookingStatuses;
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
        $tours = Tour::query()->withoutGlobalScopes()->get();
        $customers = Customer::query()->withoutGlobalScopes()->get();

        foreach ($tours as $tour) {
            $bookingCount = rand(1, 5);

            for ($i = 0; $i < $bookingCount; $i++) {
                $booking = Booking::query()->create([
                    'tour_id' => $tour->getKey(),
                    'status' => [BookingStatuses::PENDING_STATUS, BookingStatuses::CONFIRMED_STATUS][rand(0, 1)],
                ]);

                // Attach 1-3 random customers to each booking
                $selectedCustomers = $customers->random(rand(1, 3));
                $booking->customers()->attach($selectedCustomers);
            }
        }
    }
}
