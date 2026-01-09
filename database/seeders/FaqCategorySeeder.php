<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'General'],
            ['name' => 'Account'],
            ['name' => 'Billing'],
            ['name' => 'Technical'],
        ];

        foreach ($categories as $category) {
            \App\Models\FaqCategory::firstOrCreate($category);
        }
    }
}
