<div class="form-grid">
    <div class="form-main">
        <label for="title">Judul artikel <span>*</span></label>
        <input id="title" name="title" value="{{ old('title', $article->title ?? '') }}" placeholder="Isi Judul Artikel Disini  " required maxlength="190">
        @error('title')<small class="field-error">{{ $message }}</small>@enderror

        <label for="slug">Slug URL <small>(opsional, dibuat otomatis jika kosong)</small></label>
        <input id="slug" name="slug" value="{{ old('slug', $article->slug ?? '') }}" placeholder="contoh-judul-artikel">

        <label for="excerpt">Ringkasan</label>
        <textarea id="excerpt" name="excerpt" rows="3" maxlength="500" placeholder="Ringkasan singkat untuk kartu artikel...">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>

        <label for="content">Isi artikel <span>*</span></label>
        <textarea id="content" name="content" rows="18" required placeholder="Tulis artikel. Pisahkan paragraf dengan satu baris kosong.">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content')<small class="field-error">{{ $message }}</small>@enderror

        <label for="editorial_note">Catatan redaksi <small>(opsional, kosongkan jika tidak ingin ditampilkan)</small></label>
        <textarea id="editorial_note" name="editorial_note" rows="3" maxlength="1000" placeholder="Contoh: Informasi ini bersifat edukatif...">{{ old('editorial_note', $article->editorial_note ?? '') }}</textarea>
        @error('editorial_note')<small class="field-error">{{ $message }}</small>@enderror

        <label for="hashtags">Tagar berita <small>(opsional, dipisahkan dengan koma)</small></label>
        <input id="hashtags" type="text" name="hashtags" value="{{ old('hashtags', $article->hashtags ?? '') }}" maxlength="500" placeholder="(contoh: SebarSiber, CSIRT, CSIRTKabBekasi)">
        @error('hashtags')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <aside class="form-side">
        <div class="form-side-card">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <label for="publisher_name">Nama Penerbit</label>
            <input id="publisher_name" type="text" name="publisher_name" value="{{ old('publisher_name', $article->publisher_name ?? '') }}" maxlength="120" placeholder="Contoh: Tim CSIRT / Redaksi">
            @error('publisher_name')<small class="field-error">{{ $message }}</small>@enderror

            <label for="status">Status Publikasi</label>
            <select id="status" name="status" required>
                <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draf</option>
                <option value="published" @selected(old('status', $article->status ?? '') === 'published')>Publikasi</option>
            </select>

            <label for="published_at">Tanggal Publikasi</label>
            <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}">
            <small class="form-help">Zona waktu WIB. Kosongkan agar langsung terbit saat disimpan.</small>

            @php
                $existingImages = isset($article) ? $article->mediaGallery() : [];
                $hasCover = $existingImages !== [];
                $coverMode = old('cover_image_mode', isset($article) ? $article->coverImageMode() : 'original');
            @endphp

            <label for="cover_images">Gambar berita <small>(maks. 5 gambar)</small></label>
            <div class="cover-upload-area" data-gallery-drop-zone>
                <input id="cover_images" class="cover-file-input" type="file" name="cover_images[]" accept=".jpg,.jpeg,.png,.webp" multiple data-cover-input>
                <label class="cover-upload-prompt" for="cover_images">
                    <span class="cover-upload-action">Pilih gambar</span>
                    <span class="cover-upload-copy">atau seret dan lepaskan gambar di sini</span>
                </label>
            </div>
            <small class="form-help">Hanya JPG, PNG, WebP. Maksimal 2 MB per gambar.</small>
            @error('cover_images')<small class="field-error">{{ $message }}</small>@enderror
            @error('cover_images.*')<small class="field-error">{{ $message }}</small>@enderror

            @if ($hasCover)
                <div class="existing-gallery-list gallery-sort-list" data-gallery-sort-list aria-label="Urutkan gambar berita dengan menyeretnya">
                    <p class="gallery-drop-hint" data-gallery-drop-hint>Seret thumbnail untuk mengubah urutan.</p>
                    @foreach ($existingImages as $imgPath)
                        <div class="existing-gallery-item gallery-sort-item" data-gallery-item data-gallery-kind="existing" draggable="true" title="Seret untuk mengubah urutan">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($imgPath) }}" alt="Gambar {{ $loop->iteration }}">
                            <input type="hidden" name="gallery_order[]" value="existing:{{ $imgPath }}">
                            <span class="existing-gallery-remove">
                                <input type="checkbox" name="remove_images[]" value="{{ $imgPath }}">
                                <span>Hapus</span>
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="existing-gallery-list gallery-sort-list" data-gallery-sort-list aria-label="Urutkan gambar berita dengan menyeretnya">
                    <p class="gallery-drop-hint" data-gallery-drop-hint>Thumbnail yang dipilih akan muncul di sini. Seret untuk mengubah urutan.</p>
                </div>
            @endif

            <div class="cover-preview-box" data-cover-preview-box @if (! $hasCover) hidden @endif>
                <img
                    class="admin-image-preview {{ $coverMode === '2:1' ? 'is-ratio-2-1' : 'is-original' }}"
                    data-cover-preview-img
                    data-original-src="{{ $hasCover ? \Illuminate\Support\Facades\Storage::disk('public')->url($existingImages[0]) : '' }}"
                    src="{{ $hasCover ? \Illuminate\Support\Facades\Storage::disk('public')->url($existingImages[0]) : '' }}"
                    alt="Pratinjau gambar sampul"
                >
                <span class="cover-mode-label">Ukuran gambar sampul</span>
                <div class="cover-mode-options" role="radiogroup" aria-label="Pilih ukuran gambar sampul">
                    <label class="cover-mode-option">
                        <input type="radio" name="cover_image_mode" value="2:1" data-cover-mode-input @checked($coverMode === '2:1')>
                        <span>Sesuaikan 2:1</span>
                    </label>
                    <label class="cover-mode-option">
                        <input type="radio" name="cover_image_mode" value="original" data-cover-mode-input @checked($coverMode === 'original')>
                        <span>Ukuran Asli</span>
                    </label>
                </div>
                @error('cover_image_mode')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="form-actions">
            <button class="button button-primary button-full" type="submit">Simpan artikel</button>
            <a class="button button-outline button-full" href="{{ route('admin.articles.index') }}">Batal</a>
        </div>
    </aside>
</div>
