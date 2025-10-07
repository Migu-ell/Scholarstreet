<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Basic admin/test user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        // Seed baseline scholarship types (if not already existing)
        \App\Models\ScholarshipType::firstOrCreate(['name' => 'Merit Scholarship']);
        \App\Models\ScholarshipType::firstOrCreate(['name' => 'Needs-Based Scholarship']);
        \App\Models\ScholarshipType::firstOrCreate(['name' => 'Special Grant']);

        // Optional: quick sample scholars (commented out by default)
        /*
        \App\Models\Scholar::factory()->count(5)->create([
            'scholarship_type_id' => \App\Models\ScholarshipType::inRandomOrder()->first()->id,
        ]);
        */
    }
}
