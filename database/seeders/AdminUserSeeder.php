<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun admin awal dari konfigurasi aplikasi tanpa menimpa akun yang sudah dikelola melalui backend.
     * Kredensial dibaca melalui config() agar tetap tersedia ketika konfigurasi Laravel di-cache.
     */
    public function run(): void
    {
        // Baca kredensial dari config(), bukan env(), agar tetap berfungsi saat konfigurasi Laravel di-cache.
        $email = strtolower(trim((string) config('admin.email', '')));
        $password = (string) config('admin.password', '');
        $name = trim((string) config('admin.name', 'Administrator Portal'));

        if ($email === '' || $password === '') {
            $this->command?->warn(
                'Admin dilewati: isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env, '
                .'jalankan php artisan optimize:clear, lalu jalankan seeder kembali.'
            );

            return;
        }

        if (User::query()->where('is_admin', true)->exists()) {
            $this->command?->info('Akun admin sudah tersedia; perubahan akun dari backend dipertahankan.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : 'Administrator Portal',
                // Model User otomatis melakukan hashing karena atribut password memakai cast "hashed".
                'password' => $password,
                'is_admin' => true,
            ]
        );

        $this->command?->info("Akun administrator {$email} berhasil dibuat/diperbarui.");
    }
}
