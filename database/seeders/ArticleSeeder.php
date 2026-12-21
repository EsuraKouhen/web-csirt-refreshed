<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Memasukkan contoh artikel edukasi CSIRT dan memperbarui data berdasarkan slug agar seeder aman dijalankan ulang.
     */
    public function run(): void
    {
        $articles = [
            [
                'category' => 'serangan-siber',
                'title' => 'Mengenali Phishing yang Menyamar sebagai Surat Resmi Instansi',
                'slug' => 'mengenali-phishing-surat-resmi-instansi',
                'excerpt' => 'Pesan yang terlihat resmi dapat menjadi pintu masuk pencurian akun. Kenali tanda-tandanya sebelum membuka tautan atau lampiran.',
                'content' => "Phishing merupakan upaya penipuan digital yang bertujuan membuat penerima menyerahkan informasi sensitif, seperti kata sandi, kode autentikasi, atau data pribadi. Pelaku kerap menyamar sebagai unit kerja, penyedia layanan, atau pihak yang dianggap tepercaya.\n\nPesan phishing dapat menggunakan nama pengirim yang mirip dengan alamat resmi, bahasa yang mendesak, serta lampiran atau tautan yang mengarahkan penerima ke halaman tiruan. Karena itu, tampilan pesan yang profesional tidak cukup untuk membuktikan bahwa pesan tersebut benar-benar berasal dari pengirim yang sah.\n\nSebelum merespons, periksa alamat email pengirim secara lengkap, bukan hanya nama tampilannya. Arahkan kursor ke tautan untuk memeriksa alamat tujuan, waspadai permintaan kata sandi atau kode OTP, dan konfirmasikan permintaan yang tidak biasa melalui kanal komunikasi resmi yang sudah dikenal.\n\nJika terlanjur memasukkan kredensial, segera hubungi pengelola sistem atau tim keamanan informasi organisasi. Ganti kata sandi melalui kanal resmi, cabut sesi aktif jika tersedia, aktifkan autentikasi multifaktor, dan laporkan waktu kejadian serta pesan yang diterima. Jangan meneruskan pesan mencurigakan ke rekan kerja tanpa penjelasan.\n\nOrganisasi perlu mendukung kewaspadaan pengguna dengan pelatihan berkala, autentikasi multifaktor, penyaringan email, serta mekanisme pelaporan yang mudah diakses. Penanganan yang cepat dapat mengurangi peluang penyalahgunaan akun.",
                'featured' => true,
                'days_ago' => 1,
            ],
            [
                'category' => 'ransomware',
                'title' => 'Ransomware: Langkah Pencegahan dan Respons Awal di Lingkungan Kerja',
                'slug' => 'ransomware-pencegahan-dan-respons-awal',
                'excerpt' => 'Ransomware dapat mengganggu layanan dan mengunci data organisasi. Persiapan, isolasi terukur, serta pemulihan dari cadangan menjadi bagian penting respons.',
                'content' => "Ransomware adalah jenis malware yang dapat mengenkripsi data atau mengganggu akses ke sistem, kemudian pelaku meminta pembayaran agar akses dipulihkan. Dampaknya tidak hanya berupa kehilangan ketersediaan data, tetapi juga gangguan layanan publik, operasional, dan kepercayaan pengguna.\n\nPencegahan dimulai dari pengelolaan aset dan pembaruan keamanan. Organisasi perlu menerapkan pembaruan sistem operasi dan aplikasi, membatasi hak akses sesuai kebutuhan kerja, menggunakan autentikasi multifaktor, serta menonaktifkan layanan jarak jauh yang tidak diperlukan.\n\nCadangan data harus dibuat secara berkala dan diuji proses pemulihannya. Salinan cadangan sebaiknya dipisahkan dari jaringan operasional agar tidak ikut terdampak ketika akun atau perangkat utama berhasil dikuasai pelaku. Dokumentasikan pula pemilik sistem, dependensi layanan, dan prioritas pemulihan.\n\nJika terdapat indikasi ransomware, segera aktifkan prosedur respons insiden. Isolasi perangkat terdampak dari jaringan sesuai arahan tim teknis, jangan menghapus bukti atau melakukan instalasi ulang secara tergesa-gesa, dan catat waktu, gejala, nama perangkat, serta layanan yang terdampak. Koordinasikan langkah berikutnya dengan CSIRT atau tim keamanan informasi organisasi.\n\nKeputusan pemulihan harus didasarkan pada hasil analisis dan kebijakan organisasi. Jangan menjanjikan bahwa pembayaran tebusan akan memulihkan data. Setelah layanan pulih, lakukan analisis akar masalah, perbaiki celah yang dimanfaatkan, dan evaluasi efektivitas rencana kesinambungan layanan.",
                'featured' => false,
                'days_ago' => 2,
            ],
            [
                'category' => 'kebocoran-data',
                'title' => 'Kebocoran Data: Apa yang Harus Dilakukan Organisasi?',
                'slug' => 'kebocoran-data-langkah-organisasi',
                'excerpt' => 'Respons kebocoran data memerlukan verifikasi, pembatasan dampak, dokumentasi bukti, koordinasi, dan komunikasi yang terukur.',
                'content' => "Kebocoran data terjadi ketika informasi diakses, diungkapkan, atau tersedia bagi pihak yang tidak berwenang. Sumbernya dapat berupa salah konfigurasi, kredensial yang dicuri, perangkat yang hilang, kesalahan pengiriman, maupun serangan terhadap sistem.\n\nLangkah pertama adalah memverifikasi indikasi tanpa memperluas paparan. Catat sumber laporan, waktu diketahui, sistem yang diduga terdampak, jenis data, dan bukti awal yang tersedia. Hindari menyebarkan sampel data sensitif melalui kanal komunikasi yang tidak aman.\n\nBerikutnya, batasi akses yang tidak sah berdasarkan arahan penanggung jawab teknis. Tindakan dapat mencakup penonaktifan kredensial yang terindikasi bocor, pembatasan akses, perbaikan konfigurasi, atau isolasi sistem tertentu. Simpan log dan bukti digital dengan memperhatikan integritas serta rantai penguasaan bukti.\n\nKoordinasikan penanganan dengan pimpinan, pengelola sistem, fungsi hukum, pelindungan data, komunikasi publik, dan CSIRT sesuai struktur organisasi. Penilaian dampak perlu mengidentifikasi kategori data, jumlah subjek data, periode paparan, potensi penyalahgunaan, serta layanan yang terdampak.\n\nKomunikasi kepada pihak terkait harus akurat, konsisten, dan mengikuti ketentuan yang berlaku. Hindari menyampaikan kesimpulan sebelum fakta terverifikasi. Setelah insiden terkendali, lakukan analisis akar masalah, perbaiki kontrol keamanan, dokumentasikan keputusan, dan uji kembali efektivitas perbaikan.",
                'featured' => false,
                'days_ago' => 3,
            ],
            [
                'category' => 'pengetahuan-dasar',
                'title' => 'Mengapa Pembaruan Sistem Penting untuk Keamanan Siber?',
                'slug' => 'pentingnya-pembaruan-sistem-keamanan-siber',
                'excerpt' => 'Pembaruan perangkat lunak membantu menutup kerentanan yang diketahui dan menjaga sistem tetap didukung oleh pengembang.',
                'content' => "Perangkat lunak yang tidak diperbarui dapat menyimpan kerentanan yang telah diketahui publik. Ketika informasi mengenai kelemahan dan cara mitigasinya tersedia, sistem yang belum diperbaiki dapat menjadi sasaran pemindaian otomatis maupun eksploitasi yang lebih terarah.\n\nPembaruan keamanan biasanya memperbaiki celah, meningkatkan stabilitas, dan menyesuaikan komponen terhadap ancaman baru. Menunda pembaruan terlalu lama memperbesar jendela risiko, terutama pada server yang terhubung ke internet, perangkat pengguna, dan aplikasi yang memproses data penting.\n\nOrganisasi sebaiknya memiliki inventaris aset, daftar versi perangkat lunak, pemilik sistem, serta jadwal pemeliharaan. Terapkan proses uji pada lingkungan yang sesuai sebelum pembaruan ke sistem produksi, terutama untuk layanan kritis. Untuk kerentanan yang dieksploitasi secara aktif, lakukan penilaian risiko dan percepat mitigasi berdasarkan prioritas.\n\nJika pembaruan belum dapat diterapkan, dokumentasikan alasan, pemilik risiko, batas waktu, serta kontrol kompensasi seperti pembatasan akses jaringan atau penonaktifan fitur rentan. Pengecualian tidak boleh dibiarkan tanpa peninjauan.\n\nPembaruan bukan satu-satunya kontrol keamanan. Ia perlu dilengkapi dengan pencadangan, pemantauan, autentikasi yang kuat, segmentasi jaringan, dan edukasi pengguna. Namun, manajemen patch yang disiplin merupakan fondasi penting untuk mengurangi risiko serangan.",
                'featured' => false,
                'days_ago' => 4,
            ],
            [
                'category' => 'penanganan-insiden',
                'title' => 'Peran CSIRT dalam Siklus Penanganan Insiden Siber',
                'slug' => 'peran-csirt-penanganan-insiden-siber',
                'excerpt' => 'CSIRT membantu organisasi menerima laporan, menganalisis indikasi, mengoordinasikan respons, dan menyusun pembelajaran pascainsiden.',
                'content' => "Computer Security Incident Response Team (CSIRT) adalah tim yang menjalankan fungsi koordinasi dan penanganan insiden keamanan informasi. Bentuk, cakupan, dan kewenangannya dapat berbeda sesuai mandat organisasi atau sektor.\n\nSiklus penanganan insiden umumnya dimulai dari persiapan, penerimaan laporan, triase, analisis, pembatasan dampak, eradikasi, pemulihan, dan pembelajaran pascainsiden. Setiap tahap membutuhkan pencatatan yang rapi agar keputusan dapat ditelusuri dan tindakan teknis tidak saling bertentangan.\n\nLaporan awal sebaiknya memuat waktu kejadian, sistem atau layanan terdampak, gejala yang terlihat, tindakan yang telah dilakukan, serta kontak pelapor. Jangan menyertakan kata sandi, kode OTP, atau data pribadi yang tidak diperlukan. Bukti seperti log, email mencurigakan, dan tangkapan layar perlu disimpan melalui mekanisme yang disetujui organisasi.\n\nCSIRT dapat membantu melakukan penilaian awal, memberi rekomendasi mitigasi, menghubungkan pemangku kepentingan, dan menyampaikan informasi teknis yang relevan. Untuk insiden lintas unit atau lintas organisasi, koordinasi mengikuti mandat dan prosedur resmi yang berlaku.\n\nSetelah layanan pulih, tim perlu menyusun laporan pascainsiden yang memuat kronologi, dampak, akar masalah, efektivitas respons, dan daftar perbaikan. Hasil evaluasi digunakan untuk memperbarui SOP, meningkatkan kapasitas personel, serta memperkuat kontrol keamanan.",
                'featured' => false,
                'days_ago' => 5,
            ],
        ];

        // Proses setiap artikel contoh, cari kategori berdasarkan slug, lalu buat atau perbarui artikelnya.
        foreach ($articles as $item) {
            $category = Category::where('slug', $item['category'])->first();

            Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category?->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'status' => 'published',
                    'published_at' => now()->subDays($item['days_ago']),
                    'views' => 0,
                    'is_featured' => $item['featured'],
                ]
            );
        }
    }
}
