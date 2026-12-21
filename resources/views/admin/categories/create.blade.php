@extends('admin.layout')

@section('title', 'Tambah Kategori')
@section('page_heading', 'Tambah Kategori')

@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">TAKSONOMI KONTEN</span><h1>Tambah kategori</h1></div></div>
<div class="admin-panel simple-form-panel"><form method="POST" action="{{ route('admin.categories.store') }}">@csrf @include('admin.categories._form')</form></div>
@endsection
