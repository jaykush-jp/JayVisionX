<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Industry;
use App\Models\Package;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Dynamic XML sitemap.
 *
 * - Lists only canonical, publicly indexable HTTPS URLs (URLs follow APP_URL,
 *   which is https in production, matching the <link rel="canonical"> tag).
 * - Published content only: Service/Project/Blog ->active() excludes drafts and
 *   unpublished rows; there are no soft-deletes, so deleted rows never appear.
 * - <lastmod> uses real content dates and is omitted when none is reliable.
 * - No <changefreq>/<priority> (Google ignores them).
 * - Cached and auto-invalidated whenever a Service/Project/Blog/Page is saved or
 *   deleted (publish, unpublish, update, slug change, delete) via
 *   {@see \App\Models\Concerns\InvalidatesSitemap}.
 */
class SitemapController extends Controller
{
    /** Cache key shared with InvalidatesSitemap for invalidation. */
    public const CACHE_KEY = 'seo.sitemap.xml';

    public function index()
    {
        $xml = Cache::remember(self::CACHE_KEY, now()->addDay(), fn () => $this->build());

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /** Build the sitemap XML from current, published content. */
    private function build(): string
    {
        $urls = [];

        // Static, canonical, indexable pages. lastmod = freshest real content
        // date; omitted where no reliable date exists (privacy/terms).
        $urls[] = ['loc' => route('home'),     'lastmod' => $this->freshest([$this->pageDate('home'), $this->latestActive(Service::class), $this->latestActive(Project::class), $this->latestActive(Blog::class)])];
        $urls[] = ['loc' => route('about'),    'lastmod' => $this->pageDate('about')];
        $urls[] = ['loc' => route('services'), 'lastmod' => $this->freshest([$this->pageDate('services'), $this->latestActive(Service::class)])];
        $urls[] = ['loc' => route('projects'), 'lastmod' => $this->freshest([$this->pageDate('projects'), $this->latestActive(Project::class)])];
        $urls[] = ['loc' => route('blog'),     'lastmod' => $this->freshest([$this->pageDate('blog'), $this->latestActive(Blog::class)])];
        $urls[] = ['loc' => route('contact'),  'lastmod' => $this->pageDate('contact')];
        $urls[] = ['loc' => route('privacy'),  'lastmod' => null];
        $urls[] = ['loc' => route('terms'),    'lastmod' => null];

        // Pricing page (only when at least one active package exists).
        if (Package::where('is_active', true)->exists()) {
            $urls[] = ['loc' => route('pricing'), 'lastmod' => $this->latestActive(Package::class)];
        }

        // Industries index + pages (only when at least one is published, so
        // an empty listing page is never advertised to crawlers).
        if (Industry::where('is_active', true)->exists()) {
            $urls[] = ['loc' => route('industries'), 'lastmod' => $this->latestActive(Industry::class)];
        }

        // Published dynamic content (active() excludes drafts/unpublished).
        foreach (Service::active()->get(['slug', 'updated_at']) as $s) {
            $urls[] = ['loc' => route('services.show', $s->slug), 'lastmod' => $s->updated_at];
        }
        foreach (Industry::active()->get(['slug', 'updated_at']) as $in) {
            $urls[] = ['loc' => route('industries.show', $in->slug), 'lastmod' => $in->updated_at];
        }
        foreach (Project::active()->get(['slug', 'updated_at']) as $p) {
            $urls[] = ['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at];
        }
        foreach (Blog::active()->get(['slug', 'updated_at']) as $b) {
            $urls[] = ['loc' => route('blog.show', $b->slug), 'lastmod' => $b->updated_at];
        }

        return $this->render($urls);
    }

    /** Render the <urlset> XML; <lastmod> is emitted only when known. */
    private function render(array $urls): string
    {
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            if (! empty($u['lastmod'])) {
                $xml .= '    <lastmod>' . $u['lastmod']->toAtomString() . "</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return $xml;
    }

    /** Most recent updated_at among active rows of a model, or null. */
    private function latestActive(string $model): ?Carbon
    {
        $max = $model::query()->where('is_active', true)->max('updated_at');

        return $max ? Carbon::parse($max) : null;
    }

    /** updated_at of a managed Page row (if it exists), else null. */
    private function pageDate(string $name): ?Carbon
    {
        return Page::where('page_name', $name)->first()?->updated_at;
    }

    /** The newest non-null Carbon date from a list, or null. */
    private function freshest(array $dates): ?Carbon
    {
        $dates = array_values(array_filter($dates));
        if (! $dates) {
            return null;
        }
        usort($dates, fn ($a, $b) => $b->getTimestamp() <=> $a->getTimestamp());

        return $dates[0];
    }
}
