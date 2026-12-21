<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel categories beserta nama, slug unik, deskripsi opsional, dan timestamp.
     */
    public function up(): void
    {
        // Callback mendefinisikan seluruh kolom dan indeks pada tabel categories.
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('description', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel categories ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
