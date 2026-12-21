@extends('admin.layout')

@section('title', 'Pengaturan ')
@section('page_heading', 'Pengaturan    ')

@section('content')
<div class="settings-grid">
<section class="settings-column">
<div class="admin-page-heading">
    <div>
        <span class="section-kicker">PENGATURAN</span>
        <h1>Kontak & Dokumen Resmi</h1>
    </div>
</div>

<div class="admin-panel simple-form-panel">
    <form class="simple-form" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="whatsapp_number">Nomor WhatsApp</label>
        <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" maxlength="30" placeholder="Contoh: +62 895-3425-04298">
        <small class="form-help">Akan otomatis diarahkan ke tautan wa.me.</small>
        @error('whatsapp_number')<small class="field-error">{{ $message }}</small>@enderror

        <label for="telegram_number">Nomor / Username Telegram</label>
        <input id="telegram_number" type="text" name="telegram_number" value="{{ old('telegram_number', $settings['telegram_number']) }}" maxlength="50" placeholder="Contoh: +62 895-3425-04298 atau @username">
        <small class="form-help">Isi dengan nomor telepon atau @username Telegram.</small>
        @error('telegram_number')<small class="field-error">{{ $message }}</small>@enderror

        <label for="contact_email">Alamat Email</label>
        <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" maxlength="120" placeholder="Contoh: csirt@bekasikab.go.id">
        @error('contact_email')<small class="field-error">{{ $message }}</small>@enderror

        <label for="rfc2350_file">File RFC2350 (PDF)</label>
        <input id="rfc2350_file" type="file" name="rfc2350_file" accept=".pdf">
        <small class="form-help">
            Format PDF, maksimal 5 MB.
            @if ($settings['rfc2350_file'])
                File aktif: <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['rfc2350_file']) }}" target="_blank" rel="noopener noreferrer">{{ basename($settings['rfc2350_file']) }}</a>
            @elseif (file_exists(public_path('dokumen/rfc2350.pdf')))
                File default aktif: <a href="{{ asset('dokumen/rfc2350.pdf') }}" target="_blank" rel="noopener noreferrer">rfc2350.pdf</a>
            @endif
        </small>
        @error('rfc2350_file')<small class="field-error">{{ $message }}</small>@enderror

        <label for="pgp_key_file">File PGP Public Key (TXT / ASC / PGP)</label>
        <input id="pgp_key_file" type="file" name="pgp_key_file" accept=".txt,.asc,.pgp">
        <small class="form-help">
            Format TXT, ASC, atau PGP, maksimal 1 MB.
            @if ($settings['pgp_key_file'])
                File aktif: <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['pgp_key_file']) }}" target="_blank" rel="noopener noreferrer">{{ basename($settings['pgp_key_file']) }}</a>
            @elseif (file_exists(public_path('dokumen/publickeycsirt.txt')))
                File default aktif: <a href="{{ asset('dokumen/publickeycsirt.txt') }}" target="_blank" rel="noopener noreferrer">publickeycsirt.txt</a>
            @endif
        </small>
        @error('pgp_key_file')<small class="field-error">{{ $message }}</small>@enderror

        <div class="form-actions form-actions-row">
            <button class="button button-primary" type="submit">Simpan pengaturan</button>
            <a class="button button-outline" href="{{ route('admin.dashboard') }}">Kembali</a>
        </div>
    </form>
</div>
</section>

<section class="settings-column">
<div class="admin-page-heading settings-section-heading">
    <div>
        <span class="section-kicker"></span>
        <h2>Akun Administrator</h2>
        <p>Perubahan berlaku untuk akun admin yang sedang digunakan.</p>
    </div>
</div>

<div class="admin-panel simple-form-panel">
    <form class="simple-form" method="POST" action="{{ route('admin.settings.account.update') }}">
        @csrf
        @method('PUT')

        <label for="admin_email">Email admin</label>
        <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email', auth()->user()->email) }}" maxlength="255" autocomplete="email" required>
        @error('admin_email')<small class="field-error">{{ $message }}</small>@enderror

        <label for="current_password">Kata sandi saat ini</label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
        @error('current_password')<small class="field-error">{{ $message }}</small>@enderror

        <label for="new_password">Kata sandi baru <small>(opsional, minimal 8 karakter)</small></label>
        <input id="new_password" type="password" name="new_password" autocomplete="new-password" minlength="8">
        @error('new_password')<small class="field-error">{{ $message }}</small>@enderror

        <label for="new_password_confirmation">Konfirmasi kata sandi baru</label>
        <input id="new_password_confirmation" type="password" name="new_password_confirmation" autocomplete="new-password" minlength="8">

        <div class="form-actions form-actions-row">
            <button class="button button-primary" type="submit">Perbarui Akun</button>
        </div>
    </form>
</div>
</section>
</div>
@endsection
