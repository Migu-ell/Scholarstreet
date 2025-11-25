<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'student@test.local'],
            [
                'name' => 'student@test.local',
                'password' => Hash::make('password123'),
                'user_type' => 'student',
            ]
        );

        echo "\nTest student user created/updated: student@test.local\n";
    }
}
