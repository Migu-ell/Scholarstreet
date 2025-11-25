<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = \App\Models\User::whereNotNull('google_id')->get(['id','name','email','user_type','google_id'])->toArray();
echo json_encode($rows, JSON_PRETTY_PRINT);
