<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminIndustryController extends Controller
{
    public function index()
    {
        $industries = Industry::orderBy('sort_order')->paginate(15);
        return view('admin.industries.index', compact('industries'));
    }

    public function create()
    {
        return view('admin.industries.create');
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);

        $data = $this->payload($request);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'industries');
        }

        Industry::create($data);
        return redirect()->route('admin.industries.index')->with('success', 'Industry created successfully.');
    }

    public function edit(Industry $industry)
    {
        return view('admin.industries.edit', compact('industry'));
    }

    public function update(Request $request, Industry $industry)
    {
        $this->validateRequest($request);

        $data = $this->payload($request);
        if ($request->hasFile('image')) {
            if ($industry->image) Storage::disk('public')->delete($industry->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'industries');
        }

        $industry->update($data);
        return redirect()->route('admin.industries.index')->with('success', 'Industry updated successfully.');
    }

    public function destroy(Industry $industry)
    {
        if ($industry->image) Storage::disk('public')->delete($industry->image);
        $industry->delete();
        return redirect()->route('admin.industries.index')->with('success', 'Industry deleted.');
    }

    public function toggleStatus($id)
    {
        $industry = Industry::findOrFail($id);
        $industry->update(['is_active' => ! $industry->is_active]);
        return response()->json(['success' => true, 'status' => $industry->is_active]);
    }

    private function validateRequest(Request $request): void
    {
        $request->validate([
            'name'              => 'required|string|max:200',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order'        => 'nullable|integer|min:0',
        ]);
    }

    /** Build the writable attributes from the request (excludes file + raw helper fields). */
    private function payload(Request $request): array
    {
        $data = $request->except(['image', '_token', '_method', 'solutions_raw']);
        $data['slug']         = Str::slug($request->name);
        $data['solutions']    = $this->linesToArray($request->solutions_raw);
        $data['is_active']    = $request->boolean('is_active');
        $data['show_on_home'] = $request->boolean('show_on_home');
        $data['sort_order']   = (int) $request->input('sort_order', 0);
        return $data;
    }

    /** Split a textarea (one item per line) into a clean array, or null if empty. */
    private function linesToArray(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }
        $items = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $raw))));
        return $items ?: null;
    }
}
