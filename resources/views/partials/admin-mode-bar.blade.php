@if (auth()->user()?->is_admin)
    <div class="admin-mode-bar" data-admin-mode-bar role="region" aria-label="Navigasi mode admin">
        <div class="container admin-mode-bar-inner">
            <div class="admin-mode-status">
                <span class="admin-mode-badge">
                    <span class="status-pulse" aria-hidden="true"></span>
                    MODE TAMPILAN USER
                </span>
                <span class="admin-mode-note">Pratinjau tampilan pengunjung sebagai {{ auth()->user()->name }}.</span>
            </div>

            <div class="admin-mode-actions">
                @yield('admin_bar_actions')
                <div class="mode-switch mode-switch-dark" role="group" aria-label="Pilih mode tampilan">
                    <span class="mode-switch-item is-active" aria-current="page">Tampilan User</span>
                    <a class="mode-switch-item" href="{{ route('admin.dashboard') }}">Mode Admin</a>
                </div>
                <button class="admin-mode-hide" type="button" data-admin-bar-hide aria-label="Sembunyikan bilah mode tampilan" title="Sembunyikan bilah">✕</button>
            </div>
        </div>
    </div>

    <div class="admin-mode-floating" data-admin-mode-floating hidden>
        <button class="admin-mode-restore" type="button" data-admin-bar-show>Tampilan User</button>
        <a class="admin-mode-floating-link" href="{{ route('admin.dashboard') }}">Mode Admin →</a>
    </div>
@endif
