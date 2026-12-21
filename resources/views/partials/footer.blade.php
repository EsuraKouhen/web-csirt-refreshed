<footer class="site-footer site-footer-cyber">
    <div class="footer-decor-left" aria-hidden="true">
        <span class="footer-glow-slash"></span>
    </div>

    <div class="footer-decor-right" aria-hidden="true">
        <span class="footer-wave-1"></span>
        <span class="footer-wave-2"></span>
    </div>

    @php($homeBase = request()->routeIs('home') ? '' : route('home'))

    <div class="container footer-cyber-main">
        <div class="footer-cyber-brand">
            <a class="brand brand-light" href="{{ auth()->user()?->is_admin ? route('admin.dashboard') : route('login') }}" aria-label="{{ auth()->user()?->is_admin ? 'Dashboard Admin' : 'Login Admin' }}">
                <span class="brand-mark">
                    <img src="{{ asset('CSIRT/logocsirt1.png') }}" alt="Logo CSIRT">
                </span>
            </a>
            <p class="footer-cyber-slogan">Berita terkini, edukasi, dan respons insiden keamanan siber.</p>
        </div>

        <span class="footer-v-divider" aria-hidden="true"></span>

        <nav class="footer-cyber-nav" aria-label="Navigasi footer">
            <a href="{{ $homeBase }}#beranda">Beranda</a>
            <span class="footer-nav-dot" aria-hidden="true"></span>
            <a href="{{ route('news.index') }}">Berita</a>
            <span class="footer-nav-dot" aria-hidden="true"></span>
            <a href="{{ $homeBase }}#profil">Profil</a>
            <span class="footer-nav-dot" aria-hidden="true"></span>
            <a href="{{ $homeBase }}#rfc2350">RFC2350</a>
            <span class="footer-nav-dot" aria-hidden="true"></span>
            <a href="https://persandian.bekasikab.go.id/" target="_blank" rel="noopener noreferrer">Layanan</a>
            <span class="footer-nav-dot" aria-hidden="true"></span>
            <a href="{{ $homeBase }}#hubungi-kami">Hubungi Kami</a>
        </nav>

        <span class="footer-v-divider" aria-hidden="true"></span>

        <div class="footer-cyber-actions">
            <a class="footer-social-btn" href="{{ $footerContacts['wa_url'] ?? 'https://wa.me/' }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.6-1.2A9 9 0 1 0 12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M9.3 8.1c-.2-.4-.4-.4-.6-.4h-.5c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.2.2 2 3.2 5 4.4 2.5 1 3 .8 3.5.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.3-.1-.1-.3-.2-.6-.4l-1.8-.8c-.3-.1-.5-.2-.7.1-.2.3-.7.8-.9 1-.2.2-.3.2-.6.1-.3-.2-1.2-.5-2.3-1.5-.8-.8-1.5-1.7-1.6-2-.2-.3 0-.4.1-.6.1-.2.3-.4.4-.5.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.7-1.9Z" fill="currentColor"/>
                </svg>
            </a>

            <a class="footer-social-btn" href="{{ $footerContacts['tg_url'] ?? 'https://t.me/' }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram" title="Telegram">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M20.6 4.7 3.5 11.3c-.8.3-.8 1.4.1 1.7l4.3 1.4 1.6 5.1c.2.7 1.1.8 1.6.3l2.3-2.5 4.3 3.2c.7.5 1.6.1 1.7-.7l2.4-13.8c.2-.8-.6-1.5-1.2-1.3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M7.9 14.4 20.1 5.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </a>

            <a class="footer-social-btn" href="mailto:{{ $footerContacts['email'] ?? 'csirt@bekasikab.go.id' }}" aria-label="Email" title="Email">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5.5" width="17" height="13" rx="2.2" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m4.5 7 7.5 5.6L19.5 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </div>

    <div class="container footer-cyber-bottom">
        <div class="footer-copy-pill">
            <span>© {{ date('Y') }} Portal Informasi Keamanan Siber. All rights reserved.</span>
        </div>

        <div class="footer-bottom-decor" aria-hidden="true">
            <span class="footer-bottom-line"></span>
        </div>
    </div>
</footer>
