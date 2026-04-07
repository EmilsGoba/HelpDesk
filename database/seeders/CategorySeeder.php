<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Hardware',
            'Software',
            'Network / Wi-Fi',
            'Account / Login',
            'Printer',
            'Other',
        ];

        foreach ($categories as $category) {
            Category::query()->firstOrCreate([
                'name' => $category,
            ]);
        }
    }
}