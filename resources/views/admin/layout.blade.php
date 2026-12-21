<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') CSIRT Kab. Bekasi</title>
    <link rel="icon" type="image/png" href="{{ asset('CSIRT/BEKASIKAB.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="admin-page" data-session-check="{{ route('admin.session-check') }}">
    <aside class="admin-sidebar">
        <a class="brand brand-light" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark"><img src="{{ asset('CSIRT/logocsirt1.png') }}" alt="Logo CSIRT"></span>
        </a>
        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="admin-nav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> Dashboard</a>
            <a class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><span>▤</span> Kelola Konten</a>
            <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><span>◫</span> Kategori</a>
            <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><span>⚙</span> Pengaturan</a>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div><span class="admin-top-kicker">PANEL PENGELOLAAN</span><strong>@yield('page_heading', 'Dashboard')</strong></div>
            <div class="admin-topbar-right">
                <div class="mode-switch" role="group" aria-label="Pilih mode tampilan">
                    <a class="mode-switch-item" href="{{ route('home') }}">Tampilan User</a>
                    <span class="mode-switch-item is-active" aria-current="page">Mode Admin</span>
                </div>
                <div class="admin-user-dropdown" data-admin-user-dropdown>
                    <button type="button" class="admin-user admin-user-trigger" data-admin-user-toggle aria-expanded="false">
                        <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </button>
                    <div class="admin-user-menu" data-admin-user-menu hidden>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="admin-logout-btn">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        <main class="admin-content">
            @if ($errors->any())<div class="form-alert admin-flash">{{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
    <div class="confirm-dialog-overlay" data-confirm-dialog hidden>
        <section class="confirm-dialog" role="alertdialog" aria-modal="true" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-message">
            <span class="confirm-dialog-icon" aria-hidden="true">!</span>
            <h2 id="confirm-dialog-title">Konfirmasi penghapusan</h2>
            <p id="confirm-dialog-message" data-confirm-message></p>
            <div class="confirm-dialog-actions">
                <button class="button button-outline" type="button" data-confirm-cancel>Batalkan</button>
                <button class="button confirm-dialog-delete" type="button" data-confirm-accept>Hapus</button>
            </div>
        </section>
    </div>
    @include('partials.popup-alert')
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
