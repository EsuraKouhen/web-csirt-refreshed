<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'publisher_name',
        'title',
        'slug',
        'excerpt',
        'content',
        'editorial_note',
        'hashtags',
        'cover_image',
        'cover_images',
        'cover_image_mode',
        'status',
        'published_at',
        'views',
        'is_featured',
    ];

    /**
     * Menentukan konversi tipe atribut model agar tanggal, status unggulan, dan jumlah kunjungan dibaca dengan tipe yang sesuai.
     *
     * @return array Pemetaan nama kolom ke tipe data Eloquent.
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views' => 'integer',
            'cover_images' => 'array',
        ];
    }

    /**
     * Mendefinisikan relasi bahwa artikel dapat memiliki satu kategori.
     *
     * @return BelongsTo Relasi artikel ke model Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Mendefinisikan relasi penulis artikel ke model User melalui kolom user_id.
     *
     * @return BelongsTo Relasi artikel ke akun penulis.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope untuk mengambil artikel berstatus terbit yang tanggal publikasinya sudah tiba atau belum ditentukan.
     *
     * @param  Builder  $query  Query Eloquent yang sedang dibangun.
     * @return Builder Query yang sudah dibatasi pada artikel terbit.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            // Callback ini mengizinkan tanggal publikasi kosong atau tanggal yang tidak melewati waktu sekarang.
            ->where(function (Builder $builder) {
                $builder->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Memeriksa apakah artikel berstatus terbit dan sudah boleh ditampilkan berdasarkan tanggal publikasinya.
     *
     * @return bool True jika artikel boleh ditampilkan kepada pengunjung.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->lte(now()));
    }

    /**
     * Mengembalikan nama penerbit artikel yang tampil ke pengunjung, dengan fallback ke Admin CSIRT.
     */
    public function publisherDisplay(): string
    {
        return filled($this->publisher_name)
            ? $this->publisher_name
            : 'Admin CSIRT';
    }

    /**
     * Mengembalikan mode tampilan gambar sampul ('2:1' atau 'original').
     */
    public function coverImageMode(): string
    {
        return in_array($this->cover_image_mode, ['full', '2:1'], true) ? 'full' : 'original';
    }

    /**
     * Menghitung estimasi waktu baca artikel dalam satuan menit.
     */
    public function readingMinutes(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }

    /**
     * Mengembalikan daftar path gambar sampul (maksimal 5), dengan fallback ke cover_image tunggal.
     *
     * @return array<int, string>
     */
    public function mediaGallery(): array
    {
        $images = is_array($this->cover_images) ? array_values(array_filter($this->cover_images)) : [];

        if ($images !== []) {
            return array_slice($images, 0, 5);
        }

        return filled($this->cover_image) ? [$this->cover_image] : [];
    }

    /**
     * Mengembalikan daftar tagar bersih tanpa awalan # untuk ditampilkan di detail berita.
     *
     * @return array<int, string>
     */
    public function hashtagList(): array
    {
        if (! filled($this->hashtags)) {
            return [];
        }

        $parts = preg_split('/[\s,]+/', trim($this->hashtags), -1, PREG_SPLIT_NO_EMPTY);

        return collect($parts)
            ->map(fn ($tag) => ltrim(trim($tag), '#'))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
