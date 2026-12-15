<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesSitemap;
use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    use InvalidatesSitemap;

    protected $fillable = [
        'url_path', 'label',
        'primary_keyword', 'secondary_keywords',
        'meta_title', 'meta_description', 'canonical_url', 'h1',
        'og_title', 'og_description', 'og_image', 'twitter_card',
        'is_indexed', 'is_followed', 'structured_data', 'is_active',
    ];

    protected $casts = [
        'is_indexed'  => 'boolean',
        'is_followed' => 'boolean',
        'is_active'   => 'boolean',
    ];

    /** Per-request cache so the layout resolves SEO only once. */
    protected static $resolvedForPath = [];

    /** Normalize any path/URL to the stored form: "/", "/about", "/services/x". */
    public static function normalizePath(string $path): string
    {
        // Strip a full URL down to its path, drop query/hash, collapse slashes.
        $path = parse_url($path, PHP_URL_PATH) ?? $path;
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    /** The active SEO override for the current request, or null. */
    public static function resolveForCurrent(): ?self
    {
        $path = self::normalizePath(request()->path());

        if (! array_key_exists($path, self::$resolvedForPath)) {
            self::$resolvedForPath[$path] = static::query()
                ->where('is_active', true)
                ->where('url_path', $path)
                ->first();
        }

        return self::$resolvedForPath[$path];
    }

    /** "index, follow" / "noindex, follow" etc. for the robots meta tag. */
    public function robotsContent(): string
    {
        return ($this->is_indexed ? 'index' : 'noindex')
            . ', ' . ($this->is_followed ? 'follow' : 'nofollow');
    }
}
