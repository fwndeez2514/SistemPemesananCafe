<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement("ALTER TABLE users ADD COLUMN role ENUM('admin', 'vendor', 'user') DEFAULT 'user' AFTER email");
    echo "Added role column successfully.\n";
} catch (\Exception $e) {
    echo "Role column already exists or error: " . $e->getMessage() . "\n";
}
