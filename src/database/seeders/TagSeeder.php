<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tag::factory()->create([
            'title' => 'Пеший',
            'slug' => 'Пеший',
        ]);

        Tag::factory()->create([
            'title' => 'Многодневный',
            'slug' => 'Многодневный',
        ]);

        Tag::factory()->create([
            'title' => 'Экскурсионный',
            'slug' => 'Экскурсионный',
        ]);

        Tag::factory()->create([
            'title' => 'Комбинированный',
            'slug' => 'Комбинированный',
        ]);
    }
}
