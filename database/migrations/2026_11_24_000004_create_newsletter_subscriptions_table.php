<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel newsletter_subscriptions untuk menyimpan nama dan email pelanggan newsletter.
     */
    public function up(): void
    {
        // Callback mendefinisikan kolom pelanggan dan memastikan email tersimpan secara unik.
        Schema::create('newsletter_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->nullable();
            $table->string('email', 190)->unique();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel newsletter_subscriptions ketika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscriptions');
    }
};
