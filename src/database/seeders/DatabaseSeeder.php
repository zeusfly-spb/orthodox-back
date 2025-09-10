<?php

declare(strict_types=1);

namespace Database\Seeders;

use Database\Seeders\Tour\TourDateSeeder;
use Database\Seeders\Tour\TourDaySeeder;
use Database\Seeders\Tour\TourEntitySeeder;
use Database\Seeders\Tour\TourPointSeeder;
use Database\Seeders\Tour\TourServiceSeeder;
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
            TourOperatorSeeder::class,
            TaxonomyMassSeeder::class,
            EntitySeeder::class,
            UserSeeder::class,
            TourOperatorManagerSeeder::class,
            TourSeeder::class,
            TourDaySeeder::class,
            TourPointSeeder::class,
            TourServiceSeeder::class,
            TourEntitySeeder::class,
            // TourDateSeeder::class,
            NoteSeeder::class,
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
