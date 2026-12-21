@extends('admin.layout')

@section('title', 'Kategori')
@section('page_heading', 'Kategori Konten')

@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">DAFTAR KATEGORI</span><h1>Kategori Artikel</h1><p>Kelompokkan artikel agar pembaca lebih mudah menemukan topik.</p></div><a class="button button-primary" href="{{ route('admin.categories.create') }}">+ Kategori baru</a></div>
<div class="admin-panel">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Nama kategori</th><th>Slug</th><th>Jumlah artikel</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td><strong>{{ $category->name }}</strong><small class="table-subtitle">{{ $category->description }}</small></td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->articles_count }}</td>
                    <td class="table-actions"><a class="table-action" href="{{ route('admin.categories.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori ini? Artikel terkait tidak akan dihapus.">@csrf @method('DELETE')<button class="table-delete" type="submit">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="4" class="table-empty">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $categories->links() }}</div>
</div>
@endsection
