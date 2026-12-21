<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seeder kategori, artikel contoh, dan akun administrator secara berurutan.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ArticleSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
