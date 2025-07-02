<?php

declare(strict_types=1);

namespace Database\Seeders;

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
        $tours = Tour::all();
        $customers = Customer::all();

        foreach ($tours as $tour) {
            $selectedCustomers = $customers->random(rand(1, 3));

            foreach ($selectedCustomers as $customer) {
                Booking::query()->create([
                    'tour_id' => $tour->id,
                    'customer_id' => $customer->id,
                    'status' => ['pending', 'confirmed'][rand(0, 1)],
                ]);
            }
        }
    }
}
