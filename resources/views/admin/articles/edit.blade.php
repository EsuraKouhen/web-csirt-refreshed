@extends('admin.layout')

@section('title', 'Edit Artikel')
@section('page_heading', 'Edit Artikel')

@section('content')
<div class="admin-page-heading">
    <div><span class="section-kicker">PENGUBAHAN KONTEN</span><h1>Edit Konten</h1><p>Perbarui informasi dan status publikasi konten.</p></div>
</div>
<div class="admin-panel form-panel">
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.articles._form')
    </form>
</div>
@endsection
