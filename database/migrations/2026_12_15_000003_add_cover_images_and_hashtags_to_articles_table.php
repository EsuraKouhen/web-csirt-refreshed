<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom cover_images (JSON) untuk hingga 5 gambar dan hashtags untuk tagar artikel.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->json('cover_images')->nullable()->after('cover_image');
            $table->string('hashtags', 500)->nullable()->after('editorial_note');
        });
    }

    /**
     * Menghapus kolom cover_images dan hashtags ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['cover_images', 'hashtags']);
        });
    }
};
