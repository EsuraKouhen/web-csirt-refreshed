@extends('admin.layout')

@section('title', 'Tambah Konten')
@section('page_heading', 'Tambah Konten')

@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">KONTEN BARU</span><h1>Isi konten</h1><p>Isi informasi yang sudah diverifikasi dan siap dipublikasikan.</p></div></div>
<div class="admin-panel form-panel">
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.articles._form')
    </form>
</div>
@endsection
