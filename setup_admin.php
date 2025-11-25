<?php

// Setup admin credentials in the database
// Run this once: php artisan tinker < setup_admin.php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Check if admin user exists
$admin = User::where('name', 'admin')->first();

if (!$admin) {
    // Create primary admin
    User::create([
        'name' => 'admin',
        'email' => 'admin@scholarstreet.local',
        'password' => Hash::make('admin123'),
        'user_type' => 'admin',
        'phone_number' => '+63-XXX-XXXX-XXX'
    ]);
    echo "✓ Admin account created: admin / admin123\n";
} else {
    echo "✓ Admin account already exists\n";
}

// Check if superadmin exists
$superadmin = User::where('name', 'superadmin')->first();

if (!$superadmin) {
    // Create alternative admin
    User::create([
        'name' => 'superadmin',
        'email' => 'superadmin@scholarstreet.local',
        'password' => Hash::make('password'),
        'user_type' => 'admin',
        'phone_number' => '+63-XXX-XXXX-XXX'
    ]);
    echo "✓ Superadmin account created: superadmin / password\n";
} else {
    echo "✓ Superadmin account already exists\n";
}

// Verify creation
$allAdmins = User::where('user_type', 'admin')->get();
echo "\n📊 Total admin accounts: " . $allAdmins->count() . "\n";
echo "\n=== Admin Accounts ===\n";
foreach ($allAdmins as $user) {
    echo "• Name: {$user->name}\n";
    echo "  Email: {$user->email}\n";
    echo "  Type: {$user->user_type}\n\n";
}
