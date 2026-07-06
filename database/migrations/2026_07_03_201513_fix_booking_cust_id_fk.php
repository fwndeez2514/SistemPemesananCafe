<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old foreign key named 'booking_ibfk_3' (sudah ter-drop sebelumnya)
        // DB::statement('ALTER TABLE booking DROP FOREIGN KEY booking_ibfk_3');
        
        // Modify column type
        DB::statement('ALTER TABLE booking MODIFY COLUMN cust_id BIGINT UNSIGNED NOT NULL');
        
        // Add correct foreign key to 'users' table
        DB::statement('ALTER TABLE booking ADD CONSTRAINT booking_fk_cust_id FOREIGN KEY (cust_id) REFERENCES users(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE booking DROP FOREIGN KEY booking_fk_cust_id');
        DB::statement('ALTER TABLE booking MODIFY COLUMN cust_id CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE booking ADD CONSTRAINT booking_ibfk_3 FOREIGN KEY (cust_id) REFERENCES `user`(user_id)');
    }
};
