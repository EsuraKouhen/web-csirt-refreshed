<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel articles, termasuk relasi kategori/penulis, isi artikel, status, dan metadata publikasi.
     */
    public function up(): void
    {
        // Callback mendefinisikan kolom artikel, foreign key, serta indeks pencarian status dan tanggal publikasi.
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 190);
            $table->string('slug', 190)->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('content');
            $table->string('cover_image')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    /**
     * Menghapus tabel articles ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
