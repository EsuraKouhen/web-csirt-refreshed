<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorage
{
    public static function isSupabaseEnabled(): bool
    {
        return filled(config('services.supabase.url'))
            && filled(config('services.supabase.service_role_key'));
    }

    public static function put(UploadedFile $file, string $directory): string
    {
        if (! self::isSupabaseEnabled()) {
            $stored = $file->store($directory, 'public');
            if ($stored === false) {
                throw new RuntimeException('Gagal menyimpan file ke penyimpanan lokal.');
            }

            return $stored;
        }

        $directory = trim($directory, '/');
        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'bin';
        $path = ($directory !== '' ? $directory.'/' : '').Str::random(40).'.'.$extension;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.self::serviceKey(),
            'apikey' => self::serviceKey(),
            'x-upsert' => 'true',
        ])
            ->timeout(20)
            ->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
            ->post(self::baseUrl().'/storage/v1/object/'.self::bucket().'/'.$path);

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengunggah file ke Supabase Storage: '.$response->status());
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (! filled($path)) {
            return;
        }

        if (! self::isSupabaseEnabled()) {
            Storage::disk('public')->delete($path);

            return;
        }

        Http::withHeaders([
            'Authorization' => 'Bearer '.self::serviceKey(),
            'apikey' => self::serviceKey(),
        ])
            ->timeout(10)
            ->delete(self::baseUrl().'/storage/v1/object/'.self::bucket().'/'.ltrim($path, '/'));
    }

    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (! self::isSupabaseEnabled()) {
            return Storage::disk('public')->url($path);
        }

        return self::baseUrl().'/storage/v1/object/public/'.self::bucket().'/'.ltrim($path, '/');
    }

    public static function exists(?string $path): bool
    {
        if (! filled($path)) {
            return false;
        }

        if (! self::isSupabaseEnabled()) {
            return Storage::disk('public')->exists($path);
        }

        return true;
    }

    public static function get(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (! self::isSupabaseEnabled()) {
            return Storage::disk('public')->get($path);
        }

        $url = self::url($path);
        if (! $url) {
            return null;
        }

        $response = Http::timeout(10)->get($url);

        return $response->successful() ? $response->body() : null;
    }

    private static function baseUrl(): string
    {
        return rtrim((string) config('services.supabase.url'), '/');
    }

    private static function serviceKey(): string
    {
        return (string) config('services.supabase.service_role_key');
    }

    private static function bucket(): string
    {
        return trim((string) config('services.supabase.bucket', 'media'), '/');
    }
}
