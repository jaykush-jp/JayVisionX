<?php

namespace App\Models\Concerns;

use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Cache;

/**
 * Forget the cached sitemap whenever a model that appears in it changes,
 * so the sitemap stays current on publish, update, unpublish, slug change
 * and delete without any manual step.
 */
trait InvalidatesSitemap
{
    protected static function bootInvalidatesSitemap(): void
    {
        $forget = fn () => Cache::forget(SitemapController::CACHE_KEY);

        static::saved($forget);
        static::deleted($forget);
    }
}
