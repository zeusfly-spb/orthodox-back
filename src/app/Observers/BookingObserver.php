<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Booking;
use App\Models\Tour\Tour;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        $tour = Tour::query()->with(['bookings.customers'])->find($booking->getAttribute('tour_id'));

        $totalCustomers = $tour->bookings->flatMap->customers->count();

        if ($totalCustomers >= $tour->getAttribute('seats')) {
            $tour->update(['is_active' => false]);
        }
    }

    /**
     * Handle the Booking "updated" event.
     */
    public function updated(Booking $booking): void
    {
        //
    }

    /**
     * Handle the Booking "deleted" event.
     */
    public function deleted(Booking $booking): void
    {
        //
    }

    /**
     * Handle the Booking "restored" event.
     */
    public function restored(Booking $booking): void
    {
        //
    }

    /**
     * Handle the Booking "force deleted" event.
     */
    public function forceDeleted(Booking $booking): void
    {
        //
    }
}
