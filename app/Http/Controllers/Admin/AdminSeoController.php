<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminSeoController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $query = PageSeo::query()->orderBy('url_path');
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('url_path', 'like', "%{$q}%")
                  ->orWhere('label', 'like', "%{$q}%")
                  ->orWhere('meta_title', 'like', "%{$q}%");
            });
        }
        $entries = $query->paginate(15)->withQueryString();

        // Duplicate-metadata detection (across ALL rows, case-insensitive).
        $dupTitles = $this->duplicateValues('meta_title');
        $dupDescs  = $this->duplicateValues('meta_description');

        return view('admin.seo.index', compact('entries', 'q', 'dupTitles', 'dupDescs'));
    }

    public function create()
    {
        return view('admin.seo.create', ['entry' => new PageSeo(['is_indexed' => true, 'is_followed' => true, 'is_active' => true, 'twitter_card' => 'summary_large_image'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        PageSeo::create($data);

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry added for ' . $data['url_path']);
    }

    public function edit(PageSeo $seo)
    {
        return view('admin.seo.edit', ['entry' => $seo]);
    }

    public function update(Request $request, PageSeo $seo)
    {
        $seo->update($this->validated($request, $seo->id));

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry updated for ' . $seo->url_path);
    }

    public function destroy(PageSeo $seo)
    {
        $path = $seo->url_path;
        $seo->delete();

        return redirect()->route('admin.seo.index')->with('success', 'SEO entry removed for ' . $path);
    }

    /** Validate + normalize the request into model-ready data. */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['url_path' => PageSeo::normalizePath((string) $request->input('url_path', ''))]);

        $data = $request->validate([
            'url_path'           => ['required', 'string', 'max:255', Rule::unique('page_seos', 'url_path')->ignore($ignoreId)],
            'label'              => ['nullable', 'string', 'max:255'],
            'primary_keyword'    => ['nullable', 'string', 'max:255'],
            'secondary_keywords' => ['nullable', 'string', 'max:2000'],
            'meta_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'   => ['nullable', 'string', 'max:500'],
            'canonical_url'      => ['nullable', 'url', 'max:255'],
            'h1'                 => ['nullable', 'string', 'max:255'],
            'og_title'           => ['nullable', 'string', 'max:255'],
            'og_description'     => ['nullable', 'string', 'max:500'],
            'og_image'           => ['nullable', 'url', 'max:255'],
            'twitter_card'       => ['required', Rule::in(['summary', 'summary_large_image'])],
            'structured_data'    => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (filled($value)) {
                    json_decode($value);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $fail('Structured data must be valid JSON-LD. ' . json_last_error_msg() . '.');
                    }
                }
            }],
        ]);

        // Checkboxes: present = true, absent = false.
        $data['is_indexed']  = $request->boolean('is_indexed');
        $data['is_followed'] = $request->boolean('is_followed');
        $data['is_active']   = $request->boolean('is_active');

        return $data;
    }

    /** Lower-cased values that appear on more than one row for a column. */
    private function duplicateValues(string $column): array
    {
        return PageSeo::query()
            ->whereNotNull($column)
            ->get()
            ->groupBy(fn ($r) => mb_strtolower(trim((string) $r->{$column})))
            ->filter(fn ($g, $k) => $k !== '' && $g->count() > 1)
            ->keys()
            ->all();
    }
}
