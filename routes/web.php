<?php

declare(strict_types=1);

use App\Http\Controllers\BranchSwitchController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\PublicContentController;
use App\Http\Controllers\PublicSite\SitemapController;
use App\Http\Controllers\SecureMediaController;
use App\Models\CmsPost;
use Illuminate\Support\Facades\Route;

// Locale switching (Bangla default / English)
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Authenticated branch switcher (Multi-campus support)
Route::post('/admin/branch/switch', BranchSwitchController::class)
    ->middleware(['auth'])
    ->name('admin.branch.switch');

// Child Protection: Signed, policy-checked, audit-logged private file delivery
Route::get('/secure-files/{media}', [SecureMediaController::class, 'show'])
    ->middleware(['auth', 'signed'])
    ->name('secure-media.show');

// SEO Sitemap
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Public Website Routes (SSR Blade for SEO & slow Android networks)
Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PublicContentController::class, 'about'])->name('about');
Route::get('/privacy-policy', [PublicContentController::class, 'privacy'])->name('privacy');

Route::get('/academics', [PublicContentController::class, 'academics'])
    ->middleware('module:academics')
    ->name('academics');

Route::get('/zakat-calculator', [PublicContentController::class, 'zakat'])
    ->middleware('module:donations')
    ->name('zakat');

Route::middleware('module:cms')->group(function (): void {
    Route::get('/notices', static fn () => app(PublicContentController::class)->posts(CmsPost::TYPE_NOTICE))->name('notices');
    Route::get('/news', static fn () => app(PublicContentController::class)->posts(CmsPost::TYPE_NEWS))->name('news');
    Route::get('/events', static fn () => app(PublicContentController::class)->posts(CmsPost::TYPE_EVENT))->name('events');
    Route::get('/posts/{slug}', [PublicContentController::class, 'postShow'])->name('posts.show');
    Route::get('/gallery', [PublicContentController::class, 'gallery'])->name('gallery');
    Route::get('/downloads', [PublicContentController::class, 'downloads'])->name('downloads');
    Route::get('/downloads/{download}/file', [PublicContentController::class, 'downloadFile'])->name('downloads.file');
    Route::get('/faq', [PublicContentController::class, 'faq'])->name('faq');
    Route::get('/page/{slug}', [PublicContentController::class, 'page'])->name('page.show');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:public-contact')
    ->name('contact.store');
