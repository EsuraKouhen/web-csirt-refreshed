<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom is_admin untuk membedakan akun administrator dari pengguna biasa.
     */
    public function up(): void
    {
        // Callback mendefinisikan kolom hak administrator pada tabel users.
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus kolom is_admin dari tabel users.
     */
    public function down(): void
    {
        // Callback menghapus kolom hak administrator saat migrasi di-rollback.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
