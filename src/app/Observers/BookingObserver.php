<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Booking;
use App\Models\Tour\Tour;
use DB;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        $tour = Tour::query()->find($booking->getAttribute('tour_id'));

        $tourCustomersCount = DB::table('booking_customer')
            ->join('bookings', 'booking_customer.booking_id', '=', 'bookings.id')
            ->where('bookings.tour_id', $booking->getAttribute('tour_id'))
            ->count();

        if ($tourCustomersCount >= $tour->getAttribute('seats')) {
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
