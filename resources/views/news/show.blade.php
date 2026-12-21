@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt)

@section('admin_bar_actions')
    <a class="admin-bar-action" href="{{ route('admin.articles.edit', $article) }}" title="Edit artikel" aria-label="Edit artikel">
        <svg viewBox="0 0 20 20" fill="none" width="15" height="15" aria-hidden="true">
            <path d="M13.8 3.6a1.8 1.8 0 0 1 2.6 2.6L6.8 15.8l-3.6.9.9-3.6 9.7-9.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="m11.9 5.5 2.6 2.6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>
    </a>
@endsection

@section('content')
@php
    $publisherName = trim($article->publisherDisplay());
    $hasCsirtPublisherAvatar = in_array(mb_strtolower($publisherName), ['tim csirt', 'admin csirt', 'csirt'], true);
@endphp
<div class="container article-page">
    <div class="article-post-shell">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('news.index') }}">Berita</a>
            @if ($article->category)<span>/</span><a href="{{ route('categories.show', $article->category->slug) }}">{{ $article->category->name }}</a>@endif
        </div>

        <article class="article-post-card">
            <header class="article-post-header">
                <div class="article-post-author">
                    <span class="article-post-avatar{{ $hasCsirtPublisherAvatar ? ' article-post-avatar-image' : '' }}" aria-hidden="true">
                        @if ($hasCsirtPublisherAvatar)
                            <img src="{{ asset('CSIRT/BEKASIKAB.png') }}" alt="">
                        @else
                            {{ strtoupper(mb_substr($publisherName, 0, 1)) }}
                        @endif
                    </span>
                    <div class="article-post-author-meta">
                        <strong class="article-post-publisher">{{ $publisherName }}</strong>
                        <div class="article-post-submeta">
                            @if ($article->category)
                                <a href="{{ route('categories.show', $article->category->slug) }}">{{ $article->category->name }}</a>
                                <span aria-hidden="true">·</span>
                            @endif
                            <span>{{ optional($article->published_at)->format('d M Y, H:i') ?? 'Terbaru' }} WIB</span>
                        </div>
                    </div>
                </div>

                <div class="article-post-stats">
                    <span class="post-stat-pill" title="Jumlah pembaca">
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M1.5 8s2.4-4.2 6.5-4.2S14.5 8 14.5 8s-2.4 4.2-6.5 4.2S1.5 8 1.5 8Z" stroke="currentColor" stroke-width="1.4"/><circle cx="8" cy="8" r="1.8" stroke="currentColor" stroke-width="1.4"/></svg>
                        {{ number_format($article->views) }}
                    </span>
                    <button type="button" class="post-share-btn" data-copy-link="{{ url()->current() }}" aria-label="Salin tautan berita">
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6.5 9.5a3.2 3.2 0 0 0 4.5 0l2-2a3.2 3.2 0 0 0-4.5-4.5L7.4 4.1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M9.5 6.5a3.2 3.2 0 0 0-4.5 0l-2 2a3.2 3.2 0 0 0 4.5 4.5l1.1-1.1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                        <span data-copy-label>Bagikan</span>
                    </button>
                </div>
            </header>

            @php
                $mediaItems = collect($article->mediaGallery());
                $mediaModeClass = $mediaItems->isNotEmpty() ? ($article->coverImageMode() === '2:1' ? 'is-ratio-2-1' : 'is-original') : '';
            @endphp

            @if ($mediaItems->count() > 1)
                <div class="article-post-media article-media-carousel {{ $mediaModeClass }}" data-article-carousel>
                    <span class="article-media-counter" data-media-counter aria-live="polite">1/{{ $mediaItems->count() }}</span>
                    <div class="article-media-viewport">
                        <div class="article-media-track" data-media-track>
                            @foreach ($mediaItems as $imgPath)
                                <div class="article-media-slide" data-media-slide>
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($imgPath) }}" alt="{{ $article->title }} ({{ $loop->iteration }})">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="article-media-btn article-media-btn-prev" data-media-prev aria-label="Gambar sebelumnya">←</button>
                    <button type="button" class="article-media-btn article-media-btn-next" data-media-next aria-label="Gambar berikutnya">→</button>
                </div>

                <div class="article-media-dots" role="tablist" aria-label="Pilih gambar berita">
                    @foreach ($mediaItems as $imgPath)
                        <button
                            type="button"
                            class="media-dot {{ $loop->first ? 'is-active' : '' }}"
                            data-media-dot="{{ $loop->index }}"
                            aria-label="Gambar {{ $loop->iteration }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        ></button>
                    @endforeach
                </div>
            @else
                <div class="article-post-media {{ $mediaModeClass }}">
                    @if ($mediaItems->isNotEmpty())
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($mediaItems->first()) }}" alt="{{ $article->title }}">
                    @else
                        <div class="featured-art"><div class="featured-art-grid"></div><div class="featured-art-shield">S</div><span>CYBER<br>RESILIENCE</span></div>
                    @endif
                </div>
            @endif

            <div class="article-post-body">
                <h1 class="article-post-title">{{ $article->title }}</h1>

                @if (filled($article->excerpt))
                    <p class="article-post-excerpt">{{ $article->excerpt }}</p>
                @endif

                @php
                    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $article->content)))
                        ->map(fn ($p) => trim($p))
                        ->filter()
                        ->values();
                @endphp

                @if ($paragraphs->isNotEmpty())
                    <div class="article-post-full">
                        @foreach ($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach

                        @if (filled($article->editorial_note))
                            <div class="article-disclaimer">
                                <strong>Catatan redaksi</strong>
                                <p>{{ $article->editorial_note }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                @php
                    $hashtags = $article->hashtagList();
                @endphp

                @if ($hashtags !== [])
                    <div class="article-hashtags" aria-label="Topik terkait">
                        @foreach ($hashtags as $tag)
                            <a class="hashtag-pill" href="{{ route('news.index', ['q' => $tag]) }}">#{{ $tag }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        @if ($related->isNotEmpty())
            <section class="related-section related-section-wireframe">
                <div class="section-heading section-heading-bar">
                    <h2>Artikel Terkait</h2>
                </div>
                <div class="article-grid related-grid-three">
                    @foreach ($related->take(3) as $item)
                        @include('partials.article-card', ['article' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
