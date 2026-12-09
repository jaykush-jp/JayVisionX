<?php

namespace App\Models;

use App\Models\Concerns\InvalidatesSitemap;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory, InvalidatesSitemap;

    protected $fillable = [
        'title', 'slug', 'category', 'icon', 'image', 'banner_image', 'gallery',
        'short_description', 'description', 'features',
        'deliverables', 'tech_stack', 'exclusions', 'related_projects',
        'starting_price', 'price_type', 'pricing_unit', 'currency', 'estimated_delivery',
        'meta_title', 'meta_description', 'meta_keywords',
        'is_active', 'show_on_home', 'sort_order',
    ];

    protected $casts = [
        'features'         => 'array',
        'gallery'          => 'array',
        'deliverables'     => 'array',
        'tech_stack'       => 'array',
        'exclusions'       => 'array',
        'related_projects' => 'array',
        'starting_price'   => 'decimal:2',
        'is_active'        => 'boolean',
        'show_on_home'     => 'boolean',
    ];

    public function packages()
    {
        return $this->hasMany(Package::class)->orderBy('sort_order');
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/service-default.jpg');
    }

    /** Array of full URLs for the gallery images (empty if none). */
    public function getGalleryUrlsAttribute(): array
    {
        $items = is_array($this->gallery) ? $this->gallery : [];
        return array_map(fn ($p) => asset('storage/' . $p), $items);
    }
}
