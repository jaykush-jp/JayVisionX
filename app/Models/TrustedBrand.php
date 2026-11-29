<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustedBrand extends Model
{
    protected $fillable = ['name', 'logo', 'image_url', 'website_url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * Usable logo URL: an uploaded file takes precedence, otherwise the pasted
     * image URL. Null when only a text name is set.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return $this->image_url ?: null;
    }
}
