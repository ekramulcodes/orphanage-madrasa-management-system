<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CmsDownload;
use App\Models\CmsFaq;
use App\Models\CmsGalleryAlbum;
use App\Models\CmsPage;
use App\Models\CmsPost;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicContentController extends Controller
{
    public function about(): View
    {
        $page = CmsPage::query()->where('slug', 'about')->where('is_published', true)->first();
        $branches = Branch::query()->where('is_active', true)->orderByDesc('is_main')->get();

        return view('public.about', [
            'page' => $page,
            'branches' => $branches,
        ]);
    }

    public function academics(): View
    {
        $page = CmsPage::query()->where('slug', 'academics')->where('is_published', true)->first();
        $downloads = CmsDownload::query()
            ->where('is_published', true)
            ->whereIn('category', ['syllabus', 'calendar', 'prospectus'])
            ->latest()
            ->get();

        return view('public.academics', [
            'page' => $page,
            'downloads' => $downloads,
        ]);
    }

    public function zakat(): View
    {
        return view('public.zakat');
    }

    public function posts(string $type): View
    {
        abort_unless(in_array($type, [CmsPost::TYPE_NOTICE, CmsPost::TYPE_NEWS, CmsPost::TYPE_EVENT], true), 404);

        $posts = CmsPost::query()
            ->where('type', $type)
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('public.posts.index', [
            'type' => $type,
            'posts' => $posts,
        ]);
    }

    public function postShow(string $slug): View
    {
        $post = CmsPost::query()
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $related = CmsPost::query()
            ->where('type', $post->type)
            ->where('id', '!=', $post->id)
            ->published()
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('public.posts.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    public function gallery(): View
    {
        $albums = CmsGalleryAlbum::query()
            ->where('is_published', true)
            ->where('child_safe_verified', true)
            ->with(['items' => static fn ($q) => $q->where('contains_children_faces', false)])
            ->orderBy('sort_order')
            ->get();

        return view('public.gallery', ['albums' => $albums]);
    }

    public function downloads(): View
    {
        $downloads = CmsDownload::query()
            ->where('is_published', true)
            ->orderBy('category')
            ->latest()
            ->get();

        return view('public.downloads', ['downloads' => $downloads]);
    }

    public function downloadFile(CmsDownload $download): StreamedResponse
    {
        abort_unless($download->is_published, 404);
        abort_unless(Storage::disk('public')->exists($download->file_path), 404);

        $download->increment('download_count');

        return Storage::disk('public')->download($download->file_path);
    }

    public function faq(): View
    {
        $faqs = CmsFaq::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('public.faq', ['faqGroups' => $faqs]);
    }

    public function privacy(): View
    {
        $page = CmsPage::query()->where('slug', 'privacy-child-protection')->where('is_published', true)->first();

        return view('public.page', [
            'page' => $page,
            'fallbackTitle' => __('madrasa.app.privacy'),
        ]);
    }

    public function page(string $slug): View
    {
        $page = CmsPage::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.page', [
            'page' => $page,
            'fallbackTitle' => $page->localized('title'),
        ]);
    }
}
