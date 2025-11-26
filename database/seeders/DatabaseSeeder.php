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
        // Create admin user with credentials from .env (with secure defaults)
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@scholarstreet.com')],
            [
                'name' => env('ADMIN_USERNAME', 'Admin'),
                'email' => env('ADMIN_EMAIL', 'admin@scholarstreet.com'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'changeme123')),
                'phone_number' => env('ADMIN_PHONE', '09171234567'),
                'user_type' => 'admin', // CRITICAL: Mark as admin!
            ]
        );

        echo "\n✅ Admin user created/updated!\n";
        echo "   Username: " . env('ADMIN_USERNAME', 'Admin') . "\n";
        echo "   Email: " . env('ADMIN_EMAIL', 'admin@scholarstreet.com') . "\n";
        echo "   Password: (from ADMIN_PASSWORD in .env)\n";
        echo "\n⚠️  Remember to change default password in .env!\n";

        // Note: Student accounts are auto-created when:
        // 1. Admin adds a scholar (email as username, SR-code as password)
        // 2. Admin imports scholars via CSV (same as above)
        // 3. Scholar logs in via Google OAuth (if their email is in scholars table)
        // No need for a student seeder!
    }
}
