<article class="article-card">
    <div class="article-card-media">
        <a class="article-thumb {{ $article->cover_image ? ($article->coverImageMode() === '2:1' ? 'is-ratio-2-1' : 'is-original') : '' }}" href="{{ route('news.show', $article->slug) }}">
            @if ($article->cover_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->cover_image) }}" alt="{{ $article->title }}" loading="lazy">
            @else
                <span class="thumb-art" aria-hidden="true"><span class="thumb-orbit"></span><span class="thumb-core">SECURE<br>BY DESIGN</span></span>
            @endif
        </a>
    </div>
    <div class="article-card-body">
        <h3><a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a></h3>
        <p>{{ $article->excerpt }}</p>
        <div class="article-meta article-meta-three">
            <span class="meta-icon-item" title="Penerbit: {{ $article->publisherDisplay() }}">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="5.4" r="2.6" stroke="currentColor" stroke-width="1.3"/><path d="M3 13.5c.9-2.2 2.7-3.3 5-3.3s4.1 1.1 5 3.3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                <span class="meta-text">{{ $article->publisherDisplay() }}</span>
            </span>
            <span class="meta-icon-item" title="Tanggal terbit">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><rect x="2.2" y="3" width="11.6" height="10.8" rx="1.8" stroke="currentColor" stroke-width="1.3"/><path d="M5 1.8v2.4M11 1.8v2.4M2.2 6.2h11.6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                <span class="meta-text">{{ optional($article->published_at)->format('d M Y') ?? 'Terbaru' }}</span>
            </span>
        </div>
    </div>
</article>
