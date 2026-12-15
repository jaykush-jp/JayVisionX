<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesSitemap;
use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
    use InvalidatesSitemap;

    protected $fillable = [
        'name', 'slug', 'icon', 'image',
        'short_description', 'description', 'solutions',
        'meta_title', 'meta_description', 'meta_keywords',
        'is_active', 'show_on_home', 'sort_order',
    ];

    protected $casts = [
        'solutions'    => 'array',
        'is_active'    => 'boolean',
        'show_on_home' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
