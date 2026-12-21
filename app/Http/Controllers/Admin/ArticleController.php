<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar artikel beserta kategori dan penulis, dengan paginasi 12 artikel per halaman.
     */
    public function index()
    {
        $articles = Article::with(['category', 'author'])->latest()->paginate(12);

        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Menampilkan formulir pembuatan artikel dan mengambil daftar kategori untuk pilihan formulir.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.create', compact('categories'));
    }

    /**
     * Memvalidasi dan menyimpan artikel baru, termasuk slug, penulis, status unggulan, tanggal publikasi, dan gambar sampul.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi data artikel dan berkas gambar.
     */
    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title']);
        $data['user_id'] = $request->user()->id;
        $data['publisher_name'] = filled($data['publisher_name'] ?? null) ? trim($data['publisher_name']) : null;
        $data['cover_image_mode'] = $data['cover_image_mode'] ?? 'original';
        $data['hashtags'] = $this->normalizeHashtags($data['hashtags'] ?? null);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $uploaded = $this->storeUploadedImages($request);
        $orderedImages = array_slice($this->orderGalleryImages($request, [], $uploaded), 0, 5);
        if ($orderedImages !== []) {
            $data['cover_images'] = $orderedImages;
            $data['cover_image'] = $data['cover_images'][0];
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dibuat.');
    }

    /**
     * Menampilkan formulir edit untuk artikel yang dipilih beserta daftar kategori.
     *
     * @param  Article  $article  Artikel yang akan diedit, diambil melalui route model binding.
     */
    public function edit(Article $article)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.articles.edit', compact('article', 'categories'));
    }

    /**
     * Memvalidasi perubahan artikel, memperbarui data, dan mengganti gambar sampul jika ada berkas baru.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi perubahan artikel.
     * @param  Article  $article  Artikel yang akan diperbarui.
     */
    public function update(Request $request, Article $article)
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title'], $article->id);
        $data['publisher_name'] = filled($data['publisher_name'] ?? null) ? trim($data['publisher_name']) : null;
        $data['cover_image_mode'] = $data['cover_image_mode'] ?? 'original';
        $data['hashtags'] = $this->normalizeHashtags($data['hashtags'] ?? null);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $removed = collect($request->input('remove_images', []))
            ->filter(fn ($path) => is_string($path))
            ->values()
            ->all();

        $kept = collect($article->mediaGallery())
            ->reject(function ($path) use ($removed) {
                if (in_array($path, $removed, true)) {
                    Storage::disk('public')->delete($path);

                    return true;
                }

                return false;
            })
            ->values()
            ->all();

        $uploaded = $this->storeUploadedImages($request);
        $merged = array_slice($this->orderGalleryImages($request, $kept, $uploaded), 0, 5);

        $data['cover_images'] = $merged !== [] ? $merged : null;
        $data['cover_image'] = $merged[0] ?? null;

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus gambar sampul dari penyimpanan publik (jika ada), kemudian menghapus data artikel.
     *
     * @param  Article  $article  Artikel yang akan dihapus.
     */
    public function destroy(Article $article)
    {
        foreach ($article->mediaGallery() as $path) {
            Storage::disk('public')->delete($path);
        }

        $article->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Menjalankan aksi massal (publikasikan, jadikan draf, atau hapus) untuk beberapa artikel terpilih.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:articles,id'],
            'action' => ['required', 'in:publish,draft,delete'],
        ]);

        $articles = Article::whereIn('id', $validated['ids'])->get();

        if ($validated['action'] === 'publish') {
            foreach ($articles as $article) {
                $article->update([
                    'status' => 'published',
                    'published_at' => $article->published_at ?? now(),
                ]);
            }

            return back()->with('success', $articles->count().' artikel berhasil dipublikasikan.');
        }

        if ($validated['action'] === 'draft') {
            Article::whereIn('id', $validated['ids'])->update(['status' => 'draft']);

            return back()->with('success', $articles->count().' artikel berhasil diubah menjadi draf.');
        }

        foreach ($articles as $article) {
            foreach ($article->mediaGallery() as $path) {
                Storage::disk('public')->delete($path);
            }
            $article->delete();
        }

        return back()->with('success', $articles->count().' artikel berhasil dihapus.');
    }

    /**
     * Memvalidasi seluruh input artikel dan mengembalikan hanya data yang lolos aturan validasi.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi input artikel.
     * @return array Data artikel yang telah divalidasi.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publisher_name' => ['nullable', 'string', 'max:120'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'min:80'],
            'editorial_note' => ['nullable', 'string', 'max:1000'],
            'hashtags' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_images' => ['nullable', 'array', 'max:5'],
            'cover_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image_mode' => ['nullable', 'in:2:1,original'],
        ]);
    }

    /**
     * Menyimpan file gambar yang diunggah (baik cover_images[] maupun cover_image tunggal).
     *
     * @return array<int, string>
     */
    private function storeUploadedImages(Request $request): array
    {
        $paths = [];

        if ($request->hasFile('cover_images')) {
            foreach (array_slice($request->file('cover_images'), 0, 5) as $file) {
                $paths[] = $file->store('articles', 'public');
            }
        } elseif ($request->hasFile('cover_image')) {
            $paths[] = $request->file('cover_image')->store('articles', 'public');
        }

        return $paths;
    }

    /**
     * Mengurutkan gambar lama dan unggahan baru sesuai urutan item yang diseret pada formulir admin.
     *
     * @param  array<int, string>  $existing
     * @param  array<int, string>  $uploaded
     * @return array<int, string>
     */
    private function orderGalleryImages(Request $request, array $existing, array $uploaded): array
    {
        $order = $request->input('gallery_order', []);
        if (! is_array($order) || $order === []) {
            return array_values(array_merge($existing, $uploaded));
        }

        $ordered = [];
        $usedExisting = [];
        $usedUploaded = [];

        foreach ($order as $token) {
            if (! is_string($token)) {
                continue;
            }

            [$kind, $value] = array_pad(explode(':', $token, 2), 2, '');
            if ($kind === 'existing' && in_array($value, $existing, true) && ! isset($usedExisting[$value])) {
                $ordered[] = $value;
                $usedExisting[$value] = true;
            } elseif ($kind === 'new' && ctype_digit($value)) {
                $index = (int) $value;
                if (isset($uploaded[$index]) && ! isset($usedUploaded[$index])) {
                    $ordered[] = $uploaded[$index];
                    $usedUploaded[$index] = true;
                }
            }
        }

        foreach ($existing as $path) {
            if (! isset($usedExisting[$path])) {
                $ordered[] = $path;
            }
        }
        foreach ($uploaded as $index => $path) {
            if (! isset($usedUploaded[$index])) {
                $ordered[] = $path;
            }
        }

        return $ordered;
    }

    /**
     * Membersihkan input tagar menjadi daftar dipisahkan koma tanpa awalan #.
     */
    private function normalizeHashtags(?string $raw): ?string
    {
        if (! filled($raw)) {
            return null;
        }

        $tags = collect(preg_split('/[\s,]+/', trim($raw), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($tag) => ltrim(trim($tag), '#'))
            ->filter()
            ->unique()
            ->values();

        return $tags->isNotEmpty() ? $tags->implode(', ') : null;
    }

    /**
     * Membuat slug yang unik; ID artikel saat ini dapat dikecualikan ketika proses pembaruan.
     *
     * @param  string  $value  Teks judul atau slug yang akan diubah menjadi slug.
     * @param  int|null  $ignoreId  ID artikel yang tidak dihitung sebagai duplikat.
     * @return string Slug unik yang siap disimpan.
     */
    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'artikel';
        $slug = $base;
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                // Callback ini mengecualikan artikel yang sedang diedit dari pemeriksaan slug duplikat.
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
