<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\Category;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        Event::create([
            'title' => 'Tech Conference 2024',
            'description' => 'Grande conférence sur les nouvelles technologies',
            'start_date' => '2024-03-15 09:00:00',
            'end_date' => '2024-03-15 18:00:00',
            'place' => 'Paris Convention Center',
            'price' => 150.00,
            'is_free' => false,
            'capacity' => 200,
            'category_id' => Category::where('name', 'Conférence')->first()->id,
            'created_by' => $admin->id,
            'status' => 'active'
        ]);

        Event::create([
            'title' => 'Atelier Laravel',
            'description' => 'Apprenez Laravel en pratique avec des experts',
            'start_date' => '2024-03-20 14:00:00',
            'end_date' => '2024-03-20 17:00:00',
            'place' => 'Lyon Tech Hub',
            'price' => 0,
            'is_free' => true,
            'capacity' => 30,
            'category_id' => Category::where('name', 'Atelier')->first()->id,
            'created_by' => $admin->id,
            'status' => 'active'
        ]);
    }
}