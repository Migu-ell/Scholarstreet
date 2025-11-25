<?php
// Quick fix: update student user name to match email for login

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Check if user exists
$user = DB::table('users')->where('email', 'student@test.local')->first();

if (!$user) {
    // Create new user
    $id = DB::table('users')->insertGetId([
        'name' => 'student@test.local',
        'email' => 'student@test.local',
        'password' => Hash::make('password123'),
        'user_type' => 'student',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Created new user with ID: $id\n";
} else {
    // Update existing user
    DB::table('users')
        ->where('email', 'student@test.local')
        ->update([
            'name' => 'student@test.local',
            'password' => Hash::make('password123'),
            'user_type' => 'student',
            'updated_at' => now(),
        ]);
    echo "Updated existing user\n";
}

// Verify
$updated = DB::table('users')->where('email', 'student@test.local')->first();
echo "User details:\n";
echo "  ID: {$updated->id}\n";
echo "  Name: {$updated->name}\n";
echo "  Email: {$updated->email}\n";
echo "  Type: {$updated->user_type}\n";
echo "\nLogin with:\n";
echo "  Username: student@test.local\n";
echo "  Password: password123\n";
