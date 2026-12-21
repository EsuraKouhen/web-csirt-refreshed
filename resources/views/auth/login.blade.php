<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin CSIRT Kabupaten Bekasi</title>
    <link rel="icon" type="image/png" href="{{ asset('CSIRT/BEKASIKAB.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-shell">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark"><img src="{{ asset('CSIRT/CSIRT Logo.png') }}" alt="Logo CSIRT"></span>
        </a>
        <div class="login-card">
            <span class="section-kicker">PENGELOLA WEBSITE</span>
            <h1>Masuk ke dashboard</h1>
            <p>Gunakan akun administrator yang telah terdaftar.</p>
            @if (session('error'))
                <div class="form-alert" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="form-alert" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}" class="stack-form">
                @csrf
                <label for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                <label class="remember-line"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="button button-primary button-full" type="submit">Masuk ke dashboard <span>→</span></button>
            </form>
        </div>
        <a class="login-back" href="{{ route('home') }}">← Kembali ke portal</a>
    </div>
</body>
</html>
