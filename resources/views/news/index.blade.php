@extends('layouts.app')

@section('title', 'Berita Keamanan Siber CSIRT')
@section('content')
<section class="page-hero page-hero-light">
    <div class="container">
        <span class="section-kicker">PUSAT INFORMASI</span>
        <h1>Berita Keamanan Siber</h1>
        <p>Ikuti perkembangan ancaman, praktik perlindungan informasi, dan penanganan insiden.</p>
    </div>
</section>

<div class="container page-section">
    @php($hasActiveFilter = request()->filled('category') || ($sort ?? 'latest') !== 'latest')
    <div class="news-toolbar news-toolbar-wireframe">
        <form class="search-form search-form-pill" method="GET" action="{{ route('news.index') }}" data-news-ajax-form>
            @if (request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if (($sort ?? 'latest') !== 'latest')
                <input type="hidden" name="sort" value="{{ $sort }}">
            @endif
            <label class="sr-only" for="news-search">Cari berita</label>
            <input id="news-search" type="search" name="q" value="{{ $term }}" placeholder="Cari berita atau kata kunci..." required pattern=".*\S.*" title="Masukkan kata kunci pencarian.">
            <button type="submit" aria-label="Cari">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.5" stroke="currentColor" stroke-width="2"/>
                    <path d="m13.5 13.5 3.5 3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </form>

        <div class="news-filter-bar">
            <button
                type="button"
                class="filter-toggle-btn {{ $hasActiveFilter ? 'is-active' : '' }}"
                data-filter-toggle
                aria-expanded="{{ $hasActiveFilter ? 'true' : 'false' }}"
                aria-controls="news-filter-panel"
                aria-label="Filter dan urutkan berita"
            >
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5h14M6 10h8M8 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span>Filter</span>
            </button>
        </div>

        <div
            id="news-filter-panel"
            class="news-filter-panel {{ $hasActiveFilter ? 'is-open' : '' }}"
            data-filter-panel
            aria-hidden="{{ $hasActiveFilter ? 'false' : 'true' }}"
            @if (! $hasActiveFilter) inert @endif
        >
            <div class="news-filter-panel-inner">
                <div class="news-filter-panel-content">
                    <div class="filter-links">
                        <a class="{{ !request('category') ? 'selected' : '' }}" data-news-ajax-link href="{{ route('news.index', request()->except(['category', 'page'])) }}">Semua</a>
                        @foreach ($categories as $category)
                            <a class="{{ request('category') === $category->slug ? 'selected' : '' }}" data-news-ajax-link href="{{ route('news.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}">{{ $category->name }}</a>
                        @endforeach
                    </div>

                    <form class="sort-control" method="GET" action="{{ route('news.index') }}" data-news-ajax-form>
                        @if ($term !== '')
                            <input type="hidden" name="q" value="{{ $term }}">
                        @endif
                        @if (request()->filled('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <label class="sr-only" for="news-sort">Urutkan berita</label>
                        <select id="news-sort" name="sort" class="sort-select" data-auto-submit>
                            <option value="latest" @selected($sort === 'latest')>Baru ke Lama</option>
                            <option value="oldest" @selected($sort === 'oldest')>Lama ke Baru</option>
                            <option value="popular" @selected($sort === 'popular')>Populer ke Kurang Populer</option>
                            <option value="least_popular" @selected($sort === 'least_popular')>Kurang Populer ke Populer</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="news-results-wrap" data-news-results aria-live="polite" aria-busy="false">
        @if ($articles->isNotEmpty())
            <div class="article-grid article-grid-wide article-grid-instagram">
                @foreach ($articles as $article)
                    @include('partials.article-card', ['article' => $article])
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $articles->links() }}</div>
        @else
            <div class="empty-state">
                <h2>Artikel tidak ditemukan</h2>
                <p>Gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                <a class="button button-dark" data-news-ajax-link href="{{ route('news.index') }}">Tampilkan semua artikel</a>
            </div>
        @endif
    </div>

    <template data-news-skeleton-template>
        <div class="article-grid article-grid-wide article-grid-instagram news-skeleton-grid" aria-hidden="true">
            @for ($i = 0; $i < 5; $i++)
                <div class="skeleton-card">
                    <div class="skeleton-block skeleton-thumb"></div>
                    <div class="skeleton-body">
                        <div class="skeleton-block skeleton-line skeleton-title"></div>
                        <div class="skeleton-block skeleton-line skeleton-title-short"></div>
                        <div class="skeleton-block skeleton-line"></div>
                        <div class="skeleton-block skeleton-line skeleton-line-short"></div>
                        <div class="skeleton-meta">
                            <div class="skeleton-block skeleton-pill"></div>
                            <div class="skeleton-block skeleton-pill"></div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </template>
</div>
@endsection
