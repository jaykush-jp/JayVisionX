<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesSitemap;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory, InvalidatesSitemap;

    protected $fillable = [
        'title', 'slug', 'author', 'category', 'thumbnail',
        'excerpt', 'content', 'tags', 'meta_title', 'meta_description',
        'meta_keywords', 'is_active', 'is_featured', 'published_at', 'views', 'sort_order',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Publicly visible posts: active, and either published immediately
     * (published_at NULL) or scheduled for a time that has already passed.
     */
    public function scopeActive($q)
    {
        return $q->where('is_active', true)
            ->where(function ($w) {
                $w->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc');
    }

    /** True when the post is active but set to go live at a future time. */
    public function getIsScheduledAttribute(): bool
    {
        return $this->is_active && $this->published_at && $this->published_at->isFuture();
    }

    /** Date to show/readers and in schema — the scheduled date if set, else creation. */
    public function getPublishedDateAttribute()
    {
        return $this->published_at ?: $this->created_at;
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : asset('images/blog-default.svg');
    }

    /** Estimated read time in minutes (~200 words/min), at least 1. */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }
}
