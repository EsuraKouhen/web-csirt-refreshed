<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Administrator account
    |--------------------------------------------------------------------------
    |
    | Baca variabel lingkungan ADMIN_* di sini agar nilainya tetap tersedia
    | ketika konfigurasi Laravel di-cache. Kode aplikasi dan seeder harus
    | menggunakan config('admin.*'), bukan memanggil env() secara langsung.
    |
    */

    'name' => env('ADMIN_NAME', 'Administrator Portal'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
