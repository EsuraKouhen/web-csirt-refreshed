@extends('admin.layout')

@section('title', 'Edit Kategori')
@section('page_heading', 'Edit Kategori')

@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">TAKSONOMI KONTEN</span><h1>Edit kategori</h1></div></div>
<div class="admin-panel simple-form-panel"><form method="POST" action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT') @include('admin.categories._form')</form></div>
@endsection
