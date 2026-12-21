@extends('layouts.app')

@section('title', 'Kategori: '.$category->name)
@section('content')
<section class="page-hero page-hero-light">
    <div class="container">
        <span class="section-kicker">KATEGORI INFORMASI</span>
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description ?: 'Artikel dan informasi terkait '.$category->name.'.' }}</p>
    </div>
</section>

<div class="container page-section">
    @if ($articles->isNotEmpty())
        <div class="article-grid article-grid-wide">
            @foreach ($articles as $article)
                @include('partials.article-card', ['article' => $article])
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    @else
        <div class="empty-state">Belum ada artikel pada kategori ini.</div>
    @endif
</div>
@endsection
