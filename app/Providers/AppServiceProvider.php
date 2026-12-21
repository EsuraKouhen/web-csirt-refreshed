<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    if (config('app.env') === 'production') {
        URL::forceScheme('https');
    }    
    // Bagikan daftar kategori ke header agar dropdown Kategori tampil di semua halaman publik.
        View::composer('partials.header', function ($view) {
            $view->with('headerCategories', Category::query()->orderBy('name')->get());
        });

        // Bagikan tautan kontak ke footer untuk ikon WA, Telegram, dan Email.
        View::composer('partials.footer', function ($view) {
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

            $view->with('footerContacts', [
                'wa_url' => 'https://wa.me/'.$waDigits,
                'tg_url' => $tgUrl,
                'email' => SiteSetting::getValue('contact_email', 'csirt@bekasikab.go.id'),
            ]);
        });
    }
}
