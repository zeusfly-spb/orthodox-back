<?php

declare(strict_types=1);

namespace Database\Seeders;

use Database\Seeders\Tour\TourCategorySeeder;
use Database\Seeders\Tour\TourDateSeeder;
use Database\Seeders\Tour\TourDaySeeder;
use Database\Seeders\Tour\TourPointSeeder;
use Database\Seeders\Tour\TourServiceSeeder;
use Database\Seeders\Tour\TourStatusSeeder;
use Database\Seeders\Tour\TourTransportSeeder;
use Database\Seeders\Tour\TourTypeSeeder;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TagSeeder::class,
            CategorySeeder::class,
            EntityTypeSeeder::class,
            EntitySeeder::class,
            TourOperatorSeeder::class,
            UserSeeder::class,
            TourOperatorManagerSeeder::class,
            TourTypeSeeder::class,
            TourTransportSeeder::class,
            TourCategorySeeder::class,
            TourStatusSeeder::class,
            TourSeeder::class,
            TourDaySeeder::class,
            TourPointSeeder::class,
            TourServiceSeeder::class,
            TourDateSeeder::class,
            CustomerSeeder::class,
            BookingSeeder::class,
            CounterPartySeeder::class,
            UploadSeeder::class,
            ImageSeeder::class,
        ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //   'name' => 'Test User',
        //   'email' => 'test@example.com',
        // ]);
    }
}
