<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Konser Musik', 'description' => 'Event musik dan konser'],
            ['name' => 'Festival', 'description' => 'Festival budaya dan seni'],
            ['name' => 'Seminar', 'description' => 'Seminar dan workshop'],
            ['name' => 'Olahraga', 'description' => 'Event olahraga dan kompetisi'],
            ['name' => 'Pameran', 'description' => 'Pameran dan exhibition'],
            ['name' => 'Teater', 'description' => 'Pertunjukan teater dan drama'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }

        $this->command->info('Categories seeded successfully');
    }
}