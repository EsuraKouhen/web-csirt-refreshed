@if (session('success'))
    <div class="popup-alert" data-popup-alert role="alert" aria-live="polite">
        <span class="popup-alert-icon" aria-hidden="true">✓</span>
        <div class="popup-alert-body">
            <strong>Berhasil</strong>
            <p>{{ session('success') }}</p>
        </div>
        <button class="popup-alert-close" type="button" data-popup-alert-close aria-label="Tutup notifikasi">✕</button>
    </div>
@endif
