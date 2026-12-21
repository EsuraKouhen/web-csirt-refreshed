<div class="simple-form">
    <label for="name">Nama kategori <span>*</span></label>
    <input id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required maxlength="120">
    <label for="slug">Slug URL <small>(opsional)</small></label>
    <input id="slug" name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="contoh-kategori">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4" maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>
    <div class="form-actions form-actions-row">
        <button class="button button-primary" type="submit">Simpan kategori</button>
        <a class="button button-outline" href="{{ route('admin.categories.index') }}">Batal</a>
    </div>
</div>
