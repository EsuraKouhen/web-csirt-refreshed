<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Mendefinisikan relasi satu kategori yang dapat memiliki banyak artikel.
     *
     * @return HasMany Relasi kategori ke kumpulan artikel.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
