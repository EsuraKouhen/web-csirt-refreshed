<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Menyiapkan 5 berita terbaru untuk halaman beranda.
     */
    public function index()
    {
        $latest = Article::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(5)
            ->get();

        $rfcStored = SiteSetting::getValue('rfc2350_file');
        $pgpStored = SiteSetting::getValue('pgp_key_file');

        $rfcUrl = ($rfcStored && Storage::disk('public')->exists($rfcStored))
            ? Storage::disk('public')->url($rfcStored)
            : (file_exists(public_path('dokumen/rfc2350.pdf')) ? asset('dokumen/rfc2350.pdf') : null);

        $pgpUrl = ($pgpStored && Storage::disk('public')->exists($pgpStored))
            ? Storage::disk('public')->url($pgpStored)
            : (file_exists(public_path('dokumen/publickeycsirt.txt')) ? asset('dokumen/publickeycsirt.txt') : null);

        $pgpContent = ($pgpStored && Storage::disk('public')->exists($pgpStored))
            ? Storage::disk('public')->get($pgpStored)
            : (file_exists(public_path('dokumen/publickeycsirt.txt')) ? file_get_contents(public_path('dokumen/publickeycsirt.txt')) : null);

        $waDisplay = SiteSetting::getValue('whatsapp_number', '+62 895-3425-04298');
        $waDigits = preg_replace('/\D+/', '', $waDisplay);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62'.substr($waDigits, 1);
        }

        $tgDisplay = SiteSetting::getValue('telegram_number', '+62 895-3425-04298');
        $tgTrimmed = trim($tgDisplay);
        $tgUrl = str_starts_with($tgTrimmed, '@')
            ? 'https://t.me/'.ltrim($tgTrimmed, '@')
            : 'https://t.me/+'.preg_replace('/\D+/', '', $tgTrimmed);

        $siteSettings = [
            'whatsapp_number' => $waDisplay,
            'whatsapp_url' => 'https://wa.me/'.$waDigits,
            'telegram_number' => $tgDisplay,
            'telegram_url' => $tgUrl,
            'contact_email' => SiteSetting::getValue('contact_email', 'csirt@bekasikab.go.id'),
            'rfc_url' => $rfcUrl,
            'pgp_url' => $pgpUrl,
            'pgp_content' => $pgpContent,
        ];

        return view('home', compact('latest', 'siteSettings'));
    }
}
