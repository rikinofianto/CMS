<?php

namespace Modules\Seo\App\Services;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapService
{
    public function generate(): string
    {
        $sitemap = Sitemap::create();

        // Pages
        $pages = \Modules\Page\App\Models\Page::where('status', 'published')->get();
        foreach ($pages as $page) {
            $sitemap->add(
                Url::create(url('id/' . ($page->slug === 'home' ? '' : $page->slug)))
                    ->setLastModificationDate($page->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority($page->slug === 'home' ? 1.0 : 0.8)
            );
        }

        // Services
        $services = \Modules\Service\App\Models\Service::where('status', 'published')->get();
        foreach ($services as $service) {
            $sitemap->add(
                Url::create(url('id/services/' . $service->slug))
                    ->setLastModificationDate($service->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.7)
            );
        }

        // Portfolios
        $portfolios = \Modules\Portfolio\App\Models\Portfolio::where('status', 'published')->get();
        foreach ($portfolios as $portfolio) {
            $sitemap->add(
                Url::create(url('id/portfolio/' . $portfolio->slug))
                    ->setLastModificationDate($portfolio->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.6)
            );
        }

        // Blog posts
        $posts = \Modules\Blog\App\Models\Post::where('status', 'published')->get();
        foreach ($posts as $post) {
            $sitemap->add(
                Url::create(url('id/blog/' . $post->slug))
                    ->setLastModificationDate($post->updated_at)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                    ->setPriority(0.7)
            );
        }

        $path = public_path('sitemap.xml');
        $sitemap->writeToFile($path);
        return $path;
    }
}
