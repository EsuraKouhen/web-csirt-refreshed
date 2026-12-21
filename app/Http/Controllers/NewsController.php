<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Menampilkan daftar berita terbit dengan fitur pencarian, filter kategori, dan paginasi.
     *
     * @param  Request  $request  Permintaan HTTP yang dapat berisi kata kunci dan filter kategori.
     */
    public function index(Request $request)
    {
        $term = trim((string) $request->input('q', ''));
        $sort = (string) $request->input('sort', 'latest');
        if (! in_array($sort, ['latest', 'oldest', 'popular', 'least_popular'], true)) {
            $sort = 'latest';
        }

        $articles = Article::published()
            ->with(['category', 'author'])
            // Callback pencarian dijalankan hanya jika pengguna memasukkan kata kunci.
            ->when($term !== '', function ($query) use ($term) {
                // Kelompokkan pencarian pada judul, ringkasan, atau isi berita agar kondisi OR tetap terikat.
                $query->where(function ($builder) use ($term) {
                    $builder->where('title', 'like', "%{$term}%")
                        ->orWhere('excerpt', 'like', "%{$term}%")
                        ->orWhere('content', 'like', "%{$term}%");
                });
            })
            // Terapkan filter kategori hanya jika parameter kategori diisi.
            ->when($request->filled('category'), function ($query) use ($request) {
                // Batasi hasil pada berita yang relasi kategorinya memiliki slug sesuai pilihan pengguna.
                $query->whereHas('category', function ($builder) use ($request) {
                    $builder->where('slug', $request->input('category'));
                });
            })
            ->when($sort === 'oldest', fn ($query) => $query->oldest('published_at')->oldest('id'))
            ->when($sort === 'popular', fn ($query) => $query->orderByDesc('views')->latest('published_at')->latest('id'))
            ->when($sort === 'least_popular', fn ($query) => $query->orderBy('views')->latest('published_at')->latest('id'))
            ->when($sort === 'latest', fn ($query) => $query->latest('published_at')->latest('id'))
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('news.index', compact('articles', 'categories', 'term', 'sort'));
    }

    /**
     * Menampilkan detail berita yang sudah terbit, menambah penghitung kunjungan, dan mengambil berita terkait.
     *
     * @param  Article  $article  Berita yang diminta melalui route model binding.
     */
    public function show(Article $article)
    {
        abort_unless($article->isPublished(), 404);

        $article->increment('views');
        $article->load(['category', 'author']);

        $related = Article::published()
            ->with(['category', 'author'])
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('article', 'related'));
    }
}
