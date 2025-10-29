<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

        // Basic admin/test user with known password
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('scholarship2025'),
            'phone_number' => '09171234567', // Add default phone number
        ]);

        // Note: ScholarshipType model has been removed. 
        // Scholarship types are now stored as strings in the scholarship_type column.
        // Available types: Academic Excellence, Athletic Scholarship, Need-Based Scholarship,
        // Merit Scholarship, STEM Scholarship, Arts Scholarship, Community Service Scholarship, Other
        
        // Optional: quick sample scholars (commented out by default)
        /*
        $scholarshipTypes = ['Academic Excellence', 'Athletic Scholarship', 'Need-Based Scholarship', 'Merit Scholarship', 'STEM Scholarship', 'Arts Scholarship', 'Community Service Scholarship', 'Other'];
        \App\Models\Scholar::factory()->count(5)->create([
            'scholarship_type' => $scholarshipTypes[array_rand($scholarshipTypes)],
        ]);
        */
    }
}
