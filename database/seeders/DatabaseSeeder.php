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
        // Create admin user with credentials from .env 
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@scholarstreet.com')],
            [
                'name' => env('ADMIN_USERNAME', 'Admin'),
                'email' => env('ADMIN_EMAIL', 'admin@scholarstreet.com'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'changeme123')),
                'phone_number' => env('ADMIN_PHONE', '09171234567'),
                'user_type' => 'admin', //mark as admin!
            ]
        );

        echo "\n Admin user created\n";
        echo "   Username: " . env('ADMIN_USERNAME', 'Admin') . "\n";
        echo "   Email: " . env('ADMIN_EMAIL', 'admin@scholarstreet.com') . "\n";
        echo "   Password: (from ADMIN_PASSWORD in .env)\n";

        // for scholar  accounts they login when admin adds a scholar
        // (email as username, sr-code as password) then Scholar logs in via Google OAuth
        // via Google OAuth and use gsuite acc as username and sr-code as password
        
    }
}
