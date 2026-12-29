<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CmsGalleryAlbum;
use App\Models\CmsPost;
use App\Models\CmsSlider;
use App\Models\CmsTestimonial;
use App\Support\ModuleRegistry;
use App\Support\SettingsManager;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(SettingsManager $settings, ModuleRegistry $modules): View
    {
        $cmsEnabled = $modules->isEnabled('cms');

        $sliders = $cmsEnabled
            ? CmsSlider::query()->where('is_active', true)->orderBy('sort_order')->get()
            : collect();

        $notices = $cmsEnabled && $settings->get('homepage', 'show_home_notices', true)
            ? CmsPost::query()->where('type', CmsPost::TYPE_NOTICE)->published()->orderByDesc('is_pinned')->orderByDesc('published_at')->limit(5)->get()
            : collect();

        $news = $cmsEnabled && $settings->get('homepage', 'show_home_news', true)
            ? CmsPost::query()->where('type', CmsPost::TYPE_NEWS)->published()->orderByDesc('published_at')->limit(3)->get()
            : collect();

        $events = $cmsEnabled
            ? CmsPost::query()->where('type', CmsPost::TYPE_EVENT)->published()->orderBy('event_starts_at')->limit(3)->get()
            : collect();

        $galleryAlbums = $cmsEnabled && $settings->get('homepage', 'show_home_gallery', true)
            ? CmsGalleryAlbum::query()
                ->where('is_published', true)
                ->where('child_safe_verified', true)
                ->with(['items' => static fn ($q) => $q->where('contains_children_faces', false)->limit(4)])
                ->orderBy('sort_order')
                ->limit(3)
                ->get()
            : collect();

        $testimonials = $cmsEnabled && $settings->get('homepage', 'show_home_testimonials', true)
            ? CmsTestimonial::query()->where('is_published', true)->orderBy('sort_order')->limit(3)->get()
            : collect();

        $branchesCount = Branch::query()->where('is_active', true)->count();

        return view('public.home', [
            'sliders' => $sliders,
            'notices' => $notices,
            'news' => $news,
            'events' => $events,
            'galleryAlbums' => $galleryAlbums,
            'testimonials' => $testimonials,
            'branchesCount' => $branchesCount,
        ]);
    }
}
