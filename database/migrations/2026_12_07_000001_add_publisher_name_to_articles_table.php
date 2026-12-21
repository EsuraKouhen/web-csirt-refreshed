<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom publisher_name agar setiap artikel dapat memiliki nama penerbit masing-masing.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('publisher_name', 120)->nullable()->after('user_id');
        });
    }

    /**
     * Menghapus kolom publisher_name dari tabel articles ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('publisher_name');
        });
    }
};
