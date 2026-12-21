<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom opsional editorial_note untuk catatan redaksi per artikel.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->text('editorial_note')->nullable()->after('content');
        });
    }

    /**
     * Menghapus kolom editorial_note dari tabel articles ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('editorial_note');
        });
    }
};
