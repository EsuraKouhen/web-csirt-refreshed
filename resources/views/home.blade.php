@extends('layouts.app')

@section('title', 'CSIRT Kab. Bekasi')
@section('meta_description', 'Berita, edukasi, dan panduan penanganan insiden keamanan siber.')

@section('content')
<div class="home-surface">
    <div class="container home-shell">
        <section id="beranda" class="featured-hero-section home-anchor-section">
            @php($heroVideoPath = 'video/BUMPER-CSIRT.mp4')
            <div class="featured-hero-card">
                <div class="featured-hero-media">
                    @if ($heroVideoPath && file_exists(public_path($heroVideoPath)))
                        <video class="featured-hero-youtube" autoplay muted loop playsinline data-hero-video>
                            <source src="{{ asset($heroVideoPath) }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video HTML5.
                        </video>
                        <button type="button" class="hero-volume-btn" data-hero-volume-btn aria-label="Nyalakan suara" title="Nyalakan suara">
                            <svg class="icon-muted" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M11 5 6 9H3v6h3l5 4V5Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                                <path d="m16 9 5 6M21 9l-5 6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                            </svg>
                            <svg class="icon-unmuted" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M11 5 6 9H3v6h3l5 4V5Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                                <path d="M15.5 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                            </svg>
                        </button>
                    @else
                        <div class="rfc-preview-placeholder" style="position:absolute;inset:0;">
                            <span>Letakkan file video Anda di <code>public/{{ $heroVideoPath }}</code></span>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section id="berita" class="content-section latest-section home-anchor-section">
            <div class="section-heading section-heading-bar">
                <h2>Berita Terbaru</h2>
                <a class="btn-see-more" href="{{ route('news.index') }}">Lihat Selengkapnya <span aria-hidden="true">&rsaquo;</span></a>
            </div>

            @if ($latest->isNotEmpty())
                <div class="article-grid home-article-grid">
                    @foreach ($latest as $article)
                        @include('partials.article-card', ['article' => $article])
                    @endforeach
                </div>
            @else
                <div class="empty-state">Belum ada berita lain. Silakan kembali lagi untuk membaca pembaruan berikutnya.</div>
            @endif
        </section>

        <section id="profil" class="home-info-section home-anchor-section">
            <div class="section-heading section-heading-bar">
                <h2>Profil</h2>
            </div>
            <div class="profil-wireframe-card">
                <div class="profil-intro-col">
                    <div class="profil-title-pill">
                        <h3>CSIRT - Cyber Security Incident Response Team</h3>
                    </div>
                    <div class="profil-description">
                        <p>Tim Tanggap Insiden Siber (CSIRT) Pemerintah Kabupaten Bekasi, yang selanjutnya disebut BEKASIKAB-CSIRT, adalah tim khusus keamanan siber yang bertugas mengelola dan menangani insiden keamanan informasi di lingkungan Pemerintah Kabupaten Bekasi.</p>
                        <p>Sebagai garda terdepan keamanan digital daerah, BEKASIKAB-CSIRT menjalankan fungsi utama dalam mendeteksi, menanggapi, serta memulihkan sistem dan layanan publik yang terdampak serangan siber.</p>
                        <p>Dalam operasionalnya, BEKASIKAB-CSIRT dipimpin langsung oleh Kepala Dinas Komunikasi, Informatika, Persandian, dan Statistik Kabupaten Bekasi selaku Ketua. Kepemimpinan ini mencakup mandat untuk mengoordinasikan dan memfasilitasi operasional tim, mengembangkan kapasitas serta alokasi Sumber Daya Manusia (SDM), hingga melakukan pemantauan dan pelaporan pelaksanaan penanganan insiden secara berkala.</p>
                    </div>
                </div>

                <div class="profil-tujuan-col">
                    <div class="profil-tujuan-pill">
                        <h3>TUJUAN</h3>
                    </div>
                    @php($tujuanItems = [
                        ['num' => '1', 'title' => 'Deteksi Dini Insiden', 'desc' => 'Mengidentifikasi ancaman dan insiden keamanan siber secepat mungkin guna mempercepat respons serta meminimalkan dampak dan potensi kerugian.'],
                        ['num' => '2', 'title' => 'Perlindungan Data & Informasi Sensitif', 'desc' => 'Menjaga kerahasiaan dan keutuhan data dari akses tidak sah, perubahan tanpa izin, maupun kebocoran informasi yang dapat merugikan instansi.'],
                        ['num' => '3', 'title' => 'Respons Cepat & Mitigasi', 'desc' => 'Mengambil langkah taktis secara cepat untuk menghentikan eskalasi serangan serta melindungi sistem dan jaringan dari ancaman lanjutan.'],
                        ['num' => '4', 'title' => 'Identifikasi Sumber & Pola Serangan', 'desc' => 'Menelusuri asal dan metode serangan untuk menuntaskan ancaman yang sedang berlangsung sekaligus mencegah serangan serupa di masa mendatang.'],
                        ['num' => '5', 'title' => 'Pemulihan Operasional Sistem', 'desc' => 'Mengembalikan fungsi sistem, data, dan layanan yang terdampak agar aktivitas operasional instansi dapat kembali berjalan normal secara aman.'],
                        ['num' => '6', 'title' => 'Penyusunan & Pengujian Rencana Tanggap Darurat', 'desc' => 'Merancang serta menguji prosedur penanganan insiden secara berkala untuk memastikan kesiapsiagaan menghadapi berbagai skenario serangan siber.'],
                        ['num' => '7', 'title' => 'Analisis & Rekomendasi Keamanan', 'desc' => 'Mengevaluasi setiap temuan insiden guna merumuskan rekomendasi perbaikan sistem dan memperkuat pertahanan siber jangka panjang.'],
                        ['num' => '8', 'title' => 'Pengembangan Kapasitas Sumber Daya', 'desc' => 'Meningkatkan kompetensi SDM serta kesiapan infrastruktur dalam menanggulangi dan memulihkan insiden keamanan siber secara berkelanjutan.'],
                    ])
                    <div class="profil-tujuan-grid">
                        @foreach ($tujuanItems as $item)
                            <article class="profil-tujuan-card">
                                <h4><span class="profil-tujuan-num">{{ $item['num'] }}.</span> {{ $item['title'] }}</h4>
                                <p>{{ $item['desc'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="rfc2350" class="home-info-section home-anchor-section">
            <div class="section-heading section-heading-bar">
                <h2>RFC2350</h2>
            </div>
            @php($rfcPdfPath = 'dokumen/rfc2350.pdf')
            @php($rfcTxtPath = 'dokumen/publickeycsirt.txt')
            <div class="rfc-wireframe-card">
                <p class="rfc-intro-text">
                    Request For Comment (RFC) ini diciptakan dalam pengawasan ISOC atau internet society dan badan penyusun standar teknis lainnya seperti internet engineering task force atau Internet Research Task Force
                </p>

                <div class="rfc-preview-grid">
                    <div class="rfc-preview-col">
                        <h3 class="rfc-col-title">RFC-2350 BEKASIKAB CSIRT</h3>
                        <div class="rfc-preview-box">
                            @if (! empty($siteSettings['rfc_url']))
                                <object class="rfc-preview-frame" data="{{ $siteSettings['rfc_url'] }}#toolbar=1" type="application/pdf">
                                    <div class="rfc-preview-placeholder">
                                        <span>Browser Anda tidak mendukung preview PDF langsung.</span>
                                        <a class="rfc-download-btn" href="{{ $siteSettings['rfc_url'] }}" target="_blank" rel="noopener">Buka PDF</a>
                                    </div>
                                </object>
                                <div class="rfc-preview-footer">
                                    <a class="rfc-download-btn" href="{{ $siteSettings['rfc_url'] }}" download>Download PDF</a>
                                </div>
                            @else
                                <div class="rfc-preview-placeholder">
                                    <span>Menampilkan file PDF preview (yang bisa didownload)</span>
                                    <button type="button" class="rfc-download-btn is-disabled" disabled>Download PDF</button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="rfc-preview-col">
                        <h3 class="rfc-col-title">KUNCI PGP PUBLIC KEY BEKASIKAB CSIRT</h3>
                        <div class="rfc-preview-box">
                            @if (! empty($siteSettings['pgp_url']) && $siteSettings['pgp_content'] !== null)
                                <pre class="rfc-preview-text" data-pgp-content>{{ $siteSettings['pgp_content'] }}</pre>
                                <div class="rfc-preview-footer">
                                    <button type="button" class="rfc-copy-btn" data-copy-pgp aria-label="Salin PGP Public Key">
                                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <rect x="7" y="7" width="9" height="9" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                                            <path d="M13 7V5.8A1.8 1.8 0 0 0 11.2 4H5.8A1.8 1.8 0 0 0 4 5.8v5.4A1.8 1.8 0 0 0 5.8 13H7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        </svg>
                                        <span data-copy-pgp-label>Salin Public Key</span>
                                    </button>
                                </div>
                            @else
                                <div class="rfc-preview-placeholder">
                                    <span>Menampilkan file txt preview (yang bisa disalin)</span>
                                    <button type="button" class="rfc-copy-btn is-disabled" disabled>Salin Public Key</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="hubungi-kami" class="home-info-section home-anchor-section">
            <div class="section-heading section-heading-bar">
                <h2>Hubungi Kami</h2>
            </div>
            <div class="contact-hub-grid">
                <div class="contact-mockup-card">
                <div class="contact-mockup-decor" aria-hidden="true">
                    <svg viewBox="0 0 120 75" fill="none">
                        <path d="M4 66c22-2 34-18 28-26-5-7-14 2-7 10 9 9 36 2 55-22" stroke="currentColor" stroke-width="1.8" stroke-dasharray="4 4" stroke-linecap="round"/>
                        <path d="m112 8-28 14 10 5 5 10 13-29Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="m112 8-18 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <div class="contact-mockup-header">
                    <div class="contact-mockup-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none">
                            <path d="M12 24v-2a12 12 0 0 1 24 0v2" stroke="#fff" stroke-width="3.2" stroke-linecap="round"/>
                            <rect x="8.5" y="21" width="6.5" height="12" rx="3.2" fill="#fff"/>
                            <rect x="33" y="21" width="6.5" height="12" rx="3.2" fill="#fff"/>
                            <path d="M36.5 32v2.5a4.5 4.5 0 0 1-4.5 4.5h-5.5" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="24" cy="39" r="3" fill="#fff"/>
                        </svg>
                    </div>
                    <div class="contact-mockup-copy">
                        <h3>HUBUNGI KAMI</h3>
                        <p>Jika Anda memiliki pertanyaan, saran, atau laporan terkait keamanan siber, silahkan hubungi kami melalui:</p>
                    </div>
                </div>

                <div class="contact-mockup-channels">
                    <a class="contact-channel-btn contact-channel-wa" href="{{ $siteSettings['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">
                        <span class="contact-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.9-1.3A9.5 9.5 0 1 0 12 2.5Z" stroke="#fff" stroke-width="1.9" stroke-linejoin="round"/>
                                <path d="M9.1 7.8c-.2-.5-.4-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.6s1.1 3 1.3 3.2c.2.2 2.2 3.5 5.4 4.7 2.7 1 3.2.8 3.8.7.6-.1 1.8-.8 2.1-1.5.3-.7.3-1.3.2-1.5-.1-.1-.3-.2-.7-.4l-1.9-.9c-.3-.1-.5-.2-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.7.1-.3-.2-1.3-.5-2.5-1.6-.9-.8-1.6-1.9-1.7-2.2-.2-.3 0-.5.1-.7.2-.2.3-.4.5-.6.2-.2.2-.3.3-.5.1-.2 0-.4 0-.6l-.8-2Z" fill="#fff"/>
                            </svg>
                        </span>
                        <span class="contact-channel-text">{{ $siteSettings['whatsapp_number'] }}</span>
                    </a>

                    <a class="contact-channel-btn contact-channel-tg" href="{{ $siteSettings['telegram_url'] }}" target="_blank" rel="noopener noreferrer">
                        <span class="contact-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M27.5 6.2 4.6 15.1c-1.1.4-1.1 1.9.1 2.3l5.7 1.8 2.2 6.8c.3.9 1.5 1.1 2.1.4l3.1-3.3 5.7 4.2c.9.6 2.1.1 2.3-.9L29 7.8c.2-1.1-.8-2-1.5-1.6Z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M10.4 19.2 26.8 7.5" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="contact-channel-text">{{ $siteSettings['telegram_number'] }}</span>
                    </a>

                    <a class="contact-channel-btn contact-channel-email" href="mailto:{{ $siteSettings['contact_email'] }}">
                        <span class="contact-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="14" rx="2.4" stroke="#fff" stroke-width="2"/>
                                <path d="m4.5 7 7.5 5.8L19.5 7" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="contact-channel-text contact-channel-text-email">{{ $siteSettings['contact_email'] }}</span>
                    </a>
                </div>
            </div>

                <div class="contact-side-banners">
                    <div class="contact-banner-frame">
                        <img src="{{ asset('CSIRT/001aduan1jadi1.jpg') }}" alt="Informasi CSIRT Kabupaten Bekasi">
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
