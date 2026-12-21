<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Beranda CSIRT Kabupaten Bekasi">
            <span class="brand-mark">
                <img src="{{ asset('CSIRT/CSIRT Logo.png') }}" alt="Logo CSIRT">
            </span>
        </a>

        <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" data-menu-toggle>
            <span></span><span></span><span></span>
        </button>

        <div class="header-collapse" data-menu>
            @php($homeBase = request()->routeIs('home') ? '' : route('home'))
            <nav class="main-nav main-nav-framed" aria-label="Navigasi utama">
                <a href="{{ $homeBase }}#beranda" data-scroll-nav="beranda" class="nav-link {{ request()->routeIs('home') ? 'is-pill-active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 9.5 10 4l6.5 5.5V16a1 1 0 0 1-1 1h-3.8v-4.2H8.3V17H4.5a1 1 0 0 1-1-1V9.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                    <span>Beranda</span>
                </a>
                 <a href="{{ $homeBase }}#berita" data-scroll-nav="berita" class="nav-link {{ request()->routeIs('news.*', 'categories.*') ? 'is-pill-active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3.5" y="4" width="13" height="12" rx="1.8" stroke="currentColor" stroke-width="1.6"/><path d="M6.5 8h7M6.5 11h7M6.5 14h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <span>Berita</span>
                </a>
                <a href="{{ $homeBase }}#profil" data-scroll-nav="profil" class="nav-link">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="6.8" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M4.2 16.5c1.1-2.6 3.2-3.8 5.8-3.8s4.7 1.2 5.8 3.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <span>Profil</span>
                </a>
                <a href="{{ $homeBase }}#rfc2350" data-scroll-nav="rfc2350" class="nav-link">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6 3.5h5.5L15 7v9.5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-12a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M11.5 3.5V7H15" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                    <span>RFC2350</span>
                </a>
                <a href="https://persandian.bekasikab.go.id/" target="_blank" rel="noopener noreferrer" class="nav-link">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3.5" y="4.5" width="13" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M7 9.5h6M7 12.5h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <span>Layanan</span>
                </a>
                <a href="{{ $homeBase }}#hubungi-kami" data-scroll-nav="hubungi-kami" class="nav-link">
                    <svg class="nav-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.5 6.5A2 2 0 0 1 6.5 4.5h7a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H8.5L5 16.2V13.5h-.5a2 2 0 0 1-2-2v-5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                    <span>Hubungi Kami</span>
                </a>
            </nav>

            <div class="header-tools">
                <form class="header-search header-search-pill" action="{{ route('news.index') }}" method="GET" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." aria-label="Cari berita" required pattern=".*\S.*" title="Masukkan kata kunci pencarian.">
                    <button class="header-search-btn" type="submit" aria-label="Cari berita">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <circle cx="9" cy="9" r="5.5" stroke="currentColor" stroke-width="1.9"/>
                            <path d="m13.5 13.5 3.5 3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                        </svg>
                    </button>
                </form>

                @if (auth()->user()?->is_admin)
                    <a class="admin-user" href="{{ route('admin.dashboard') }}" title="Dashboard Admin">
                        <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</header>
