<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old FK constraint yang references tabel 'user' lama
        DB::statement('ALTER TABLE transaksi DROP FOREIGN KEY transaksi_ibfk_2');

        // Ubah type cust_id dari char(36) ke bigint unsigned agar cocok dengan users.id
        DB::statement('ALTER TABLE transaksi MODIFY COLUMN cust_id BIGINT UNSIGNED NOT NULL');

        // Tambah FK baru yang references ke tabel 'users' (Laravel auth)
        DB::statement('ALTER TABLE transaksi ADD CONSTRAINT transaksi_fk_cust_id FOREIGN KEY (cust_id) REFERENCES users(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE transaksi DROP FOREIGN KEY transaksi_fk_cust_id');
        DB::statement('ALTER TABLE transaksi MODIFY COLUMN cust_id CHAR(36) NOT NULL');
        DB::statement('ALTER TABLE transaksi ADD CONSTRAINT transaksi_ibfk_2 FOREIGN KEY (cust_id) REFERENCES `user`(user_id)');
    }
};
