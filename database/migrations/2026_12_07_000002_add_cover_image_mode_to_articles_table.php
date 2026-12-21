<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom cover_image_mode untuk menyimpan pilihan tampilan gambar sampul (2:1 atau ukuran asli).
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('cover_image_mode', 20)->default('original')->after('cover_image');
        });
    }

    /**
     * Menghapus kolom cover_image_mode dari tabel articles ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('cover_image_mode');
        });
    }
};
