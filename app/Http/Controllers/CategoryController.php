<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Menampilkan detail kategori dan daftar artikel terbit yang termasuk dalam kategori tersebut.
     *
     * @param  Category  $category  Kategori yang dipilih melalui route model binding.
     */
    public function show(Category $category)
    {
        $articles = $category->articles()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(9);

        return view('categories.show', compact('category', 'articles'));
    }
}
