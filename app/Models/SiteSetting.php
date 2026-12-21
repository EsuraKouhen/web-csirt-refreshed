<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Mengambil nilai pengaturan berdasarkan key dengan nilai default jika belum tersedia.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $value = static::query()->where('key', $key)->value('value');

        return filled($value) ? $value : $default;
    }

    /**
     * Menyimpan atau memperbarui nilai pengaturan berdasarkan key.
     */
    public static function setValue(string $key, ?string $value): void
    {
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => filled($value) ? trim($value) : null]
        );
    }
}
