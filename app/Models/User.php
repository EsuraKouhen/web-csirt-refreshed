<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'current_session_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Menentukan konversi tipe atribut pengguna, termasuk hash kata sandi dan nilai boolean hak admin.
     *
     * @return array Pemetaan nama kolom ke tipe data Eloquent.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Mendefinisikan relasi bahwa satu pengguna dapat menjadi penulis banyak artikel.
     *
     * @return HasMany Relasi pengguna ke kumpulan artikel.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
