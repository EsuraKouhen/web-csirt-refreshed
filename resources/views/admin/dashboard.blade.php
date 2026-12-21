@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard Admin')

@section('content')
<div class="admin-welcome">
    <div><span class="section-kicker">SELAMAT DATANG</span><h1>Kelola Informasi CSIRT.</h1><p>Pantau publikasi dan perbarui konten keamanan siber dari satu tempat.</p></div>
    <a class="button button-primary" href="{{ route('admin.articles.create') }}">+ Konten baru</a>
</div>

<div class="stats-grid">
    <div class="stat-card"><span>Total Konten</span><strong data-count-up="{{ $stats['articles'] }}">{{ $stats['articles'] }}</strong><small>Semua status</small></div>
    <div class="stat-card"><span>Dipublikasi</span><strong data-count-up="{{ $stats['published'] }}">{{ $stats['published'] }}</strong><small>Terlihat oleh publik</small></div>
    <div class="stat-card"><span>Draf</span><strong data-count-up="{{ $stats['drafts'] }}">{{ $stats['drafts'] }}</strong><small>Belum dipublikasikan</small></div>
    <div class="stat-card"><span>Kategori</span><strong data-count-up="{{ $stats['categories'] }}">{{ $stats['categories'] }}</strong><small>Topik informasi</small></div>
    <div class="stat-card"><span>Total pembaca</span><strong data-count-up="{{ $stats['total_views'] }}">{{ number_format($stats['total_views']) }}</strong><small>Akumulasi pembaca artikel</small></div>
</div>

<div class="admin-panel">
    <div class="admin-panel-heading"><div><span class="section-kicker">AKTIVITAS KONTEN</span><h2>Artikel terbaru</h2></div><a class="text-link" href="{{ route('admin.articles.index') }}">Kelola artikel →</a></div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Judul Konten</th><th>Kategori</th><th>Penerbit</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
            <tbody>
            @forelse ($recentArticles as $article)
                <tr>
                    <td><strong>{{ $article->title }}</strong></td>
                    <td>{{ $article->category?->name ?? '—' }}</td>
                    <td>{{ $article->publisherDisplay() }}</td>
                    <td>
                        @if ($article->isPublished())
                            <span class="status-pill status-published">Terbit</span>
                        @elseif ($article->status === 'published')
                            <span class="status-pill status-draft">Terjadwal</span>
                        @else
                            <span class="status-pill status-draft">Draf</span>
                        @endif
                    </td>
                    <td>{{ $article->created_at->format('d M Y') }}</td>
                    <td><a class="table-action" href="{{ route('admin.articles.edit', $article) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="table-empty">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
