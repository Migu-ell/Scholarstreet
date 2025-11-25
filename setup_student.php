<?php
// Direct database check and user creation

define('LARAVEL_START', microtime(true));

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "=== Student User Setup ===\n\n";

// Check existing users
echo "Existing users:\n";
$users = User::all(['id', 'name', 'email', 'user_type']);
foreach ($users as $u) {
    echo "  ID: {$u->id}, Name: {$u->name}, Email: {$u->email}, Type: {$u->user_type}\n";
}

if ($users->isEmpty()) {
    echo "  (No users found)\n";
}

echo "\n";

// Create or update student
$hashedPassword = Hash::make('password123');

$student = User::updateOrCreate(
    ['email' => 'student@test.local'],
    [
        'name' => 'teststudent',
        'email' => 'student@test.local',
        'password' => $hashedPassword,
        'user_type' => 'student',
    ]
);

echo "Student user created/updated:\n";
echo "  ID: {$student->id}\n";
echo "  Name: {$student->name}\n";
echo "  Email: {$student->email}\n";
echo "  User Type: {$student->user_type}\n";
echo "\n";

echo "Login credentials:\n";
echo "  Username: teststudent\n";
echo "  Password: password123\n";
echo "\n";

// Verify password hash works
$testCredentials = [
    'name' => 'teststudent',
    'password' => 'password123',
];

if (Hash::check('password123', $student->password)) {
    echo "✓ Password verification successful\n";
} else {
    echo "✗ Password verification failed\n";
}
