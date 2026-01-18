<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Conférence',
            'Atelier',
            'Séminaire',
            'Concert',
            'Festival',
            'Sport',
            'Exposition',
            'Networking'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}