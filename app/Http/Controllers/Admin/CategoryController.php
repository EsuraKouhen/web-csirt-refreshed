<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori beserta jumlah artikel pada setiap kategori.
     */
    public function index()
    {
        $categories = Category::withCount('articles')->orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menampilkan formulir untuk menambahkan kategori baru.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Memvalidasi input kategori, membuat slug unik, dan menyimpan kategori baru.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi data kategori.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dibuat.');
    }

    /**
     * Menampilkan formulir edit untuk kategori yang dipilih.
     *
     * @param  Category  $category  Kategori yang akan diedit.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Memvalidasi dan menyimpan perubahan data kategori dengan tetap menjaga keunikan slug.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi perubahan kategori.
     * @param  Category  $category  Kategori yang akan diperbarui.
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $category->id);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori yang dipilih dari database.
     *
     * @param  Category  $category  Kategori yang akan dihapus.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Kategori dihapus. Artikel terkait tetap tersimpan tanpa kategori.');
    }

    /**
     * Menghasilkan slug kategori yang belum digunakan oleh kategori lain.
     *
     * @param  string  $value  Nama atau slug kategori yang akan diproses.
     * @param  int|null  $ignoreId  ID kategori yang dikecualikan saat memperbarui data.
     * @return string Slug unik untuk disimpan ke database.
     */
    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'kategori';
        $slug = $base;
        $counter = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                // Kategori yang sedang diperbarui tidak dianggap sebagai duplikat dirinya sendiri.
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
