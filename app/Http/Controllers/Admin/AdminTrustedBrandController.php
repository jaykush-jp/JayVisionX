<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TrustedBrand;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminTrustedBrandController extends Controller
{
    public function index()
    {
        $brands = TrustedBrand::orderBy('sort_order')->orderByDesc('id')->paginate(15);

        $section = [
            'eyebrow'       => Setting::get('trusted_eyebrow', 'Businesses growing with JayVisionX'),
            'heading'       => Setting::get('trusted_heading', 'Trusted by growing businesses.'),
            'subheading'    => Setting::get('trusted_subheading', 'From neighbourhood businesses to familiar brands, JayVisionX helps teams reach customers across India, the UAE, the UK, the USA and beyond.'),
            'review_show'   => (bool) Setting::get('google_review_show', '1'),
            'review_rating' => Setting::get('google_review_rating', '4.8'),
            'review_count'  => Setting::get('google_review_count', ''),
            'review_url'    => Setting::get('google_review_url', ''),
        ];

        return view('admin.trusted-brands.index', compact('brands', 'section'));
    }

    public function create()
    {
        return view('admin.trusted-brands.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = ImageUploader::store($request->file('logo'), 'brands');
        }

        TrustedBrand::create($data);

        return redirect()->route('admin.trusted-brands.index')->with('success', 'Brand added.');
    }

    public function edit(TrustedBrand $trustedBrand)
    {
        return view('admin.trusted-brands.edit', ['brand' => $trustedBrand]);
    }

    public function update(Request $request, TrustedBrand $trustedBrand)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            if ($trustedBrand->logo) Storage::disk('public')->delete($trustedBrand->logo);
            $data['logo'] = ImageUploader::store($request->file('logo'), 'brands');
        }

        $trustedBrand->update($data);

        return redirect()->route('admin.trusted-brands.index')->with('success', 'Brand updated.');
    }

    public function destroy(TrustedBrand $trustedBrand)
    {
        if ($trustedBrand->logo) Storage::disk('public')->delete($trustedBrand->logo);
        $trustedBrand->delete();

        return redirect()->route('admin.trusted-brands.index')->with('success', 'Brand deleted.');
    }

    public function toggleStatus($id)
    {
        $brand = TrustedBrand::findOrFail($id);
        $brand->update(['is_active' => ! $brand->is_active]);

        return response()->json(['success' => true, 'status' => $brand->is_active]);
    }

    /** Save the section heading + Google review card settings. */
    public function settings(Request $request)
    {
        $data = $request->validate([
            'trusted_eyebrow'      => 'nullable|string|max:120',
            'trusted_heading'      => 'nullable|string|max:160',
            'trusted_subheading'   => 'nullable|string|max:500',
            'google_review_rating' => 'nullable|numeric|min:0|max:5',
            'google_review_count'  => 'nullable|integer|min:0',
            'google_review_url'    => 'nullable|url|max:500',
        ]);

        Setting::set('trusted_eyebrow', trim((string) ($data['trusted_eyebrow'] ?? '')));
        Setting::set('trusted_heading', trim((string) ($data['trusted_heading'] ?? '')));
        Setting::set('trusted_subheading', trim((string) ($data['trusted_subheading'] ?? '')));
        Setting::set('google_review_show', $request->boolean('google_review_show') ? '1' : '');
        Setting::set('google_review_rating', (string) ($data['google_review_rating'] ?? '4.8'));
        Setting::set('google_review_count', (string) ($data['google_review_count'] ?? '0'));
        Setting::set('google_review_url', trim((string) ($data['google_review_url'] ?? '')));

        return redirect()->route('admin.trusted-brands.index')->with('success', 'Section settings saved.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name'        => 'required|string|max:120',
            // Not the strict `image` rule — that rejects SVG. mimes covers the types.
            'logo'        => 'nullable|mimes:jpg,jpeg,png,webp,svg,gif|max:3072',
            'image_url'   => 'nullable|url|max:500',
            'website_url' => 'nullable|url|max:255',
            'sort_order'  => 'nullable|integer',
        ], [
            'logo.mimes' => 'Logo must be a JPG, PNG, WEBP, SVG or GIF file.',
            'logo.max'   => 'Logo is too large — keep it under 3 MB.',
            'image_url.url' => 'Image URL must be a valid link (https://...).',
        ]);

        return [
            'name'        => $request->input('name'),
            'image_url'   => trim((string) $request->input('image_url')) ?: null,
            'website_url' => $request->input('website_url'),
            'sort_order'  => (int) $request->input('sort_order', 0),
            'is_active'   => $request->boolean('is_active'),
        ];
    }
}
