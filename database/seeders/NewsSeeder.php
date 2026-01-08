<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5 news items with recent dates (most recent first)
        \App\Models\News::factory()->create([
            'published_at' => now()->subDays(1),
        ]);
        \App\Models\News::factory()->create([
            'published_at' => now()->subDays(3),
        ]);
        \App\Models\News::factory()->create([
            'published_at' => now()->subDays(7),
        ]);
        \App\Models\News::factory()->create([
            'published_at' => now()->subDays(14),
        ]);
        \App\Models\News::factory()->create([
            'published_at' => now()->subDays(21),
        ]);
    }
}
