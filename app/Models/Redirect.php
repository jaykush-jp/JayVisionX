<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Redirect extends Model
{
    public const CACHE_KEY = 'redirects.active_map';

    protected $fillable = [
        'from_path', 'to_url', 'status_code', 'is_active', 'hits', 'note',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'status_code' => 'integer',
    ];

    protected static function booted(): void
    {
        // Keep the cached lookup map in sync with any change.
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Normalize a path to a leading slash, no trailing slash, no query/fragment. */
    public static function normalizePath(string $path): string
    {
        $path = parse_url(trim($path), PHP_URL_PATH) ?? $path;
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    /**
     * Cached map of active redirects keyed by normalized from_path:
     * [ '/old' => ['id' => 1, 'to' => '/new', 'status' => 301] ].
     */
    public static function activeMap(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::query()
                ->where('is_active', true)
                ->get(['id', 'from_path', 'to_url', 'status_code'])
                ->mapWithKeys(fn ($r) => [
                    $r->from_path => [
                        'id'     => $r->id,
                        'to'     => $r->to_url,
                        'status' => in_array((int) $r->status_code, [301, 302], true) ? (int) $r->status_code : 301,
                    ],
                ])
                ->all();
        });
    }
}
