<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CSIRT Kabupaten Bekasi')</title>
    <meta name="description" content="@yield('meta_description', 'Informasi, edukasi, dan panduan keamanan siber untuk organisasi dan masyarakat.')">
    <link rel="icon" type="image/png" href="{{ asset('CSIRT/BEKASIKAB.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body @if (auth()->user()?->is_admin) data-session-check="{{ route('admin.session-check') }}" @endif>
    @include('partials.admin-mode-bar')
    @include('partials.header')
    @include('partials.popup-alert')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
