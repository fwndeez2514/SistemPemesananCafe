<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add status column to menu if not exists
        if (!Schema::hasColumn('menu', 'status')) {
            DB::statement("ALTER TABLE menu ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'tersedia' AFTER harga");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('menu', 'status')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
