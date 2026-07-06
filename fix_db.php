<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement("ALTER TABLE transaksi ADD COLUMN status VARCHAR(50) DEFAULT 'Masuk'");
    echo "Added status column.\n";
} catch (\Exception $e) {
    echo "Status column already exists or error: " . $e->getMessage() . "\n";
}

try {
    DB::statement("ALTER TABLE transaksi ADD COLUMN total_harga DECIMAL(15,2) DEFAULT 0");
    echo "Added total_harga column.\n";
} catch (\Exception $e) {
    echo "Total_harga column already exists or error: " . $e->getMessage() . "\n";
}
