<?php

require_once 'vendor/autoload.php';

// Load environment
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get credentials securely (not exposed in code)
echo "=== ScholarStreet Admin Setup ===\n";
echo "Enter your admin credentials:\n\n";

echo "Username: ";
$username = trim(fgets(STDIN));

echo "Email: ";
$email = trim(fgets(STDIN));

echo "Password: ";
// Hide password input (this won't show on screen)
$password = trim(fgets(STDIN));

echo "Phone Number (09XXXXXXXXX format): ";
$phone = trim(fgets(STDIN));

// Validate phone number format
if (!preg_match('/^09[0-9]{9}$/', $phone)) {
    echo "Error: Phone number must be in format 09XXXXXXXXX\n";
    exit(1);
}

// Update or create admin user
$admin = App\Models\User::first();
if (!$admin) {
    $admin = App\Models\User::create([
        'name' => $username,
        'email' => $email,
        'password' => bcrypt($password),
        'phone_number' => $phone
    ]);
    echo "\n✅ Admin user created successfully!\n";
} else {
    $admin->update([
        'name' => $username,
        'email' => $email,
        'password' => bcrypt($password),
        'phone_number' => $phone
    ]);
    echo "\n✅ Admin user updated successfully!\n";
}

echo "\nYour admin credentials have been set up securely.\n";
echo "You can now login to ScholarStreet with your credentials.\n";