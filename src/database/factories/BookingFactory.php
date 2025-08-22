<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingStatuses;
use App\Enums\PaymentStatuses;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Tour\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'customer_id' => Customer::factory(),
            'status' => $this->faker->randomElement(BookingStatuses::getValues()),
            'payment_status' => $this->faker->randomElement(PaymentStatuses::getValues()),
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        $this->afterCreating(function (Booking $booking) {
            $booking->customers()->attach(
                Customer::query()->inRandomOrder()
                    ->limit(rand(1, 3))
                    ->pluck('id')
                    ->toArray()
            );
        });
    }
}
