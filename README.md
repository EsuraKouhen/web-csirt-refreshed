# Portal Informasi Keamanan Siber CSIRT Kabupaten Bekasi

Aplikasi portal berita dan informasi keamanan siber berbasis Laravel. Portal menyediakan berita untuk publik dan panel admin untuk mengelola artikel, kategori, akun administrator, kontak, serta dokumen resmi.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- Composer
- SQLite secara default, atau MySQL/MariaDB
- Node.js dan npm untuk pengembangan aset frontend berbasis Vite

Pastikan ekstensi PHP untuk driver database yang dipilih tersedia, misalnya `pdo_sqlite` untuk SQLite atau `pdo_mysql` untuk MySQL.

## Fitur

### Halaman publik

- Beranda dengan berita terbaru, profil CSIRT, kontak, dan informasi RFC 2350.
- Daftar berita dengan pencarian, filter kategori, pengurutan, dan pagination.
- Detail berita dengan galeri gambar, ringkasan, tagar, dan rekomendasi berita terkait.
- Halaman kategori dan halaman informasi/panduan.
- Pendaftaran newsletter.
- Hitungan pembaca bertambah setiap kali halaman detail berita dibuka.

### Panel admin

- Login administrator dan dashboard ringkasan.
- Membuat, mengubah, menerbitkan, mengarsipkan sebagai draf, serta menghapus artikel.
- Mengelola kategori dan menghapus artikel secara massal.
- Mengunggah maksimal lima gambar per artikel (JPG, PNG, atau WebP; maksimal 2 MB per gambar), mengubah urutannya dengan drag-and-drop, serta memilih mode sampul.
- Mengubah email dan kata sandi akun admin dengan verifikasi kata sandi saat ini.
- Mengubah informasi kontak dan mengunggah dokumen RFC 2350 serta PGP Public Key.

## Persiapan lokal

### 1. Pasang dependensi PHP

```bash
composer install
```

### 2. Siapkan file environment

Linux/macOS:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 3. Atur database

Konfigurasi `.env.example` memakai SQLite. Buat file database jika belum ada:

Linux/macOS:

```bash
touch database/database.sqlite
```

Windows PowerShell:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

Jika menggunakan MySQL/MariaDB, atur `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu siapkan databasenya.

### 4. Atur akun administrator awal

Isi variabel berikut di `.env` sebelum menjalankan seeder:

```dotenv
ADMIN_NAME="Admin CSIRT"
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD="ganti-dengan-password-kuat"
```

Gunakan password kuat dan jangan membagikan atau memasukkan file `.env` ke Git. Seeder membuat akun dari konfigurasi ini hanya jika belum ada akun administrator di database. Setelah akun dibuat, email dan password dapat dikelola melalui **Admin → Pengaturan**; menjalankan seeder kembali tidak menimpa akun admin yang sudah ada.

### 5. Jalankan migrasi, seeder, dan siapkan penyimpanan publik

```bash
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat kategori dan artikel contoh. Jika variabel akun admin belum diisi, akun admin akan dilewati.

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka alamat yang ditampilkan oleh Artisan, biasanya <http://127.0.0.1:8000>. Halaman login admin tersedia di `/admin/login`.

## Pengembangan aset frontend

Halaman aplikasi saat ini menggunakan aset statis di `public/css/app.css` dan `public/js/app.js`. Vite juga dikonfigurasi untuk sumber aset di `resources/css` dan `resources/js`.

```bash
npm install
npm run dev
```

Untuk membuat hasil build Vite:

```bash
npm run build
```

## Pengujian

Jalankan suite pengujian Laravel dengan:

```bash
php artisan test
```

## Struktur penting

```text
app/Http/Controllers/       Controller halaman publik dan admin
app/Models/                 Model artikel, kategori, pengguna, dan pengaturan
database/migrations/        Struktur tabel database
database/seeders/           Kategori, artikel contoh, dan akun admin awal
public/css/app.css          Stylesheet aplikasi
public/js/app.js            JavaScript aplikasi
public/CSIRT/               Aset gambar/logo CSIRT
resources/views/            Template Blade publik dan admin
routes/web.php              Definisi route aplikasi
storage/app/public/         Gambar artikel dan dokumen unggahan
```

## Keamanan dan deployment

- Atur `APP_ENV=production` dan `APP_DEBUG=false` pada deployment.
- Gunakan HTTPS dan password admin yang kuat.
- Jangan commit `.env`, kredensial, atau file database lokal.
- Pastikan direktori `storage` dan `bootstrap/cache` dapat ditulis oleh proses web server.
- Setelah mengubah konfigurasi environment di server, jalankan `php artisan config:clear` atau bangun ulang cache konfigurasi sesuai proses deployment.
