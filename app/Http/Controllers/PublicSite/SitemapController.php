<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\CmsPost;
use App\Support\ModuleRegistry;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(ModuleRegistry $modules): Response
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('contact'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
            ['loc' => route('privacy'), 'lastmod' => now()->toAtomString(), 'priority' => '0.6'],
        ];

        if ($modules->isEnabled('academics')) {
            $urls[] = ['loc' => route('academics'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'];
        }

        if ($modules->isEnabled('donations')) {
            $urls[] = ['loc' => route('zakat'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'];
        }

        if ($modules->isEnabled('cms')) {
            foreach (['notices', 'news', 'events', 'gallery', 'downloads', 'faq'] as $routeName) {
                $urls[] = ['loc' => route($routeName), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'];
            }

            CmsPost::query()->published()->orderByDesc('updated_at')->limit(200)->get()->each(
                static function (CmsPost $post) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('posts.show', $post->slug),
                        'lastmod' => $post->updated_at?->toAtomString() ?? now()->toAtomString(),
                        'priority' => '0.6',
                    ];
                }
            );

            CmsPage::query()->where('is_published', true)->where('is_system', false)->get()->each(
                static function (CmsPage $page) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('page.show', $page->slug),
                        'lastmod' => $page->updated_at?->toAtomString() ?? now()->toAtomString(),
                        'priority' => '0.6',
                    ];
                }
            );
        }

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
