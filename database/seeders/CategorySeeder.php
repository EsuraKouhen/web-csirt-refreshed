<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Membuat kategori awal portal dan memperbarui data kategori yang sudah ada berdasarkan slug.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Pengetahuan Dasar', 'slug' => 'pengetahuan-dasar', 'description' => 'Konsep dasar keamanan informasi dan praktik perlindungan digital.'],
            ['name' => 'Serangan Siber', 'slug' => 'serangan-siber', 'description' => 'Informasi dan edukasi mengenai teknik serta pola serangan siber.'],
            ['name' => 'Ransomware', 'slug' => 'ransomware', 'description' => 'Pencegahan dan penanganan ancaman ransomware.'],
            ['name' => 'Kebocoran Data', 'slug' => 'kebocoran-data', 'description' => 'Perlindungan data dan langkah respons ketika terjadi paparan data.'],
            ['name' => 'Penanganan Insiden', 'slug' => 'penanganan-insiden', 'description' => 'Prosedur koordinasi, respons, pemulihan, dan pembelajaran insiden.'],
        ];

        // Simpan setiap kategori; updateOrCreate mencegah kategori duplikat saat seeder dijalankan ulang.
        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
