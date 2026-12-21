@extends('admin.layout')

@section('title', 'Konten')
@section('page_heading', 'Kelola Konten')

@section('content')
<div class="admin-page-heading">
    <div><span class="section-kicker">PUBLIKASI</span><h1>Daftar konten</h1><p>Kelola draf dan konten yang telah dipublikasikan.</p></div>
    <div class="admin-heading-actions">
        <button type="button" class="button button-outline" data-bulk-mode-toggle>Pilih konten</button>
        <a class="button button-primary" href="{{ route('admin.articles.create') }}">+ Konten baru</a>
    </div>
</div>

<div class="admin-panel">
    <form method="POST" action="{{ route('admin.articles.bulk') }}" data-bulk-form>
        @csrf
        <div class="bulk-toolbar" data-bulk-toolbar hidden>
            <span class="bulk-count"><strong data-bulk-count>0</strong> artikel dipilih</span>
            <div class="bulk-actions">
                <select class="bulk-select" data-bulk-status-select aria-label="Pilih status artikel">
                    <option value="">Ubah status</option>
                    <option value="publish">Jadikan Terbit</option>
                    <option value="draft">Jadikan Draf</option>
                </select>
                <button class="button button-outline bulk-btn" type="submit" name="action" value="" data-bulk-apply disabled>Terapkan</button>
                <button class="button bulk-btn bulk-btn-danger" type="submit" name="action" value="delete" data-bulk-btn data-confirm="Hapus semua konten yang dipilih?" disabled>Hapus Terpilih</button>
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="col-check"><input type="checkbox" data-select-all aria-label="Pilih semua artikel"></th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Status</th>
                        <th>Diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td class="col-check"><input type="checkbox" name="ids[]" value="{{ $article->id }}" data-select-item aria-label="Pilih {{ $article->title }}"></td>
                        <td><strong>{{ $article->title }}</strong><small class="table-subtitle">{{ $article->slug }}</small></td>
                        <td>{{ $article->category?->name ?? '—' }}</td>
                        <td>{{ $article->publisherDisplay() }}</td>
                        <td>
                            @if ($article->isPublished())
                                <span class="status-pill status-published">Terbit</span>
                            @elseif ($article->status === 'published')
                                <span class="status-pill status-draft">Terjadwal ({{ optional($article->published_at)->format('d M H:i') }})</span>
                            @else
                                <span class="status-pill status-draft">Draf</span>
                            @endif
                        </td>
                        <td>{{ $article->updated_at->format('d M Y') }}</td>
                        <td class="table-actions">
                            @if ($article->isPublished())
                                <a class="table-action table-action-muted" href="{{ route('news.show', $article->slug) }}">Lihat</a>
                            @endif
                            <a class="table-action" href="{{ route('admin.articles.edit', $article) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="table-empty">Belum ada artikel.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </form>
    <div class="admin-pagination">{{ $articles->links() }}</div>
</div>
@endsection
