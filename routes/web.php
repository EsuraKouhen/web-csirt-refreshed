<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureSingleSession;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{article:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/panduan-insiden', [PageController::class, 'guide'])->name('pages.guide');
Route::get('/tentang', [PageController::class, 'about'])->name('pages.about');
Route::get('/rfc2350', [PageController::class, 'rfc2350'])->name('pages.rfc2350');
Route::get('/layanan', [PageController::class, 'services'])->name('pages.services');
Route::get('/media/{path}', function (string $path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path));
})->where('path', '.*')->name('media.public');
Route::post('/berlangganan', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');

Route::get('/admin/login', [AuthController::class, 'create'])
    ->middleware('guest')
    ->name('login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.store');
Route::post('/admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

// Kelompokkan route dashboard di bawah prefix /admin, nama admin.*, dan middleware autentikasi serta pemeriksaan hak admin.
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', EnsureAdmin::class])
    // Callback mendaftarkan seluruh halaman dashboard dan pengelolaan artikel/kategori.
    ->group(function () {
        Route::get('session-check', fn () => response()->noContent())->name('session-check');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('articles/bulk', [AdminArticleController::class, 'bulkAction'])->name('articles.bulk');
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::get('pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
        Route::put('pengaturan/akun', [AdminSettingController::class, 'updateAccount'])->name('settings.account.update');
    });
