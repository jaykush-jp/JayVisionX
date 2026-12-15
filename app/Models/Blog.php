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
        'meta_keywords', 'is_active', 'is_featured', 'views', 'sort_order',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : asset('images/blog-default.jpg');
    }

    /** Estimated read time in minutes (~200 words/min), at least 1. */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($words / 200));
    }
}
