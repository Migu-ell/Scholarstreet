<?php
// Recreate scholarship_types table manually

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Creating scholarship_types table ===\n\n";

// Drop if exists
if (Schema::hasTable('scholarship_types')) {
    Schema::drop('scholarship_types');
    echo "Dropped existing scholarship_types table\n";
}

// Create the table
Schema::create('scholarship_types', function ($table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('description')->nullable();
    $table->boolean('active')->default(true);
    $table->timestamps();
});

echo "✓ Created scholarship_types table\n\n";

// Insert sample scholarships
$scholarships = [
    ['name' => 'Academic Excellence', 'description' => 'For students with outstanding academic performance'],
    ['name' => 'Financial Need', 'description' => 'For students from low-income families'],
    ['name' => 'Sports Scholarship', 'description' => 'For student-athletes'],
    ['name' => 'STEM Scholarship', 'description' => 'For Science, Technology, Engineering, Math majors'],
    ['name' => 'Disadvantaged Sector', 'description' => 'For underprivileged students'],
];

foreach ($scholarships as $scholarship) {
    DB::table('scholarship_types')->insert([
        'name' => $scholarship['name'],
        'description' => $scholarship['description'],
        'active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

echo "✓ Inserted " . count($scholarships) . " sample scholarships:\n";
foreach ($scholarships as $s) {
    echo "  - {$s['name']}\n";
}

echo "\nDone!\n";
