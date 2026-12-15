<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminRedirectController extends Controller
{
    public function index()
    {
        $redirects = Redirect::orderByDesc('updated_at')->paginate(20);
        return view('admin.redirects.index', compact('redirects'));
    }

    public function create()
    {
        return view('admin.redirects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Redirect::create($data);
        return redirect()->route('admin.redirects.index')->with('success', 'Redirect created.');
    }

    public function edit(Redirect $redirect)
    {
        return view('admin.redirects.edit', compact('redirect'));
    }

    public function update(Request $request, Redirect $redirect)
    {
        $data = $this->validated($request, $redirect->id);
        $redirect->update($data);
        return redirect()->route('admin.redirects.index')->with('success', 'Redirect updated.');
    }

    public function destroy(Redirect $redirect)
    {
        $redirect->delete();
        return redirect()->route('admin.redirects.index')->with('success', 'Redirect deleted.');
    }

    public function toggleStatus($id)
    {
        $redirect = Redirect::findOrFail($id);
        $redirect->update(['is_active' => ! $redirect->is_active]);
        return response()->json(['success' => true, 'status' => $redirect->is_active]);
    }

    /** Validate + normalize. $ignoreId skips the current row for the unique check. */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['from_path' => Redirect::normalizePath((string) $request->input('from_path'))]);

        $validated = $request->validate([
            'from_path'   => ['required', 'string', 'max:255', 'starts_with:/', Rule::unique('redirects', 'from_path')->ignore($ignoreId)],
            'to_url'      => ['required', 'string', 'max:255'],
            'status_code' => ['required', Rule::in([301, 302])],
            'note'        => ['nullable', 'string', 'max:255'],
        ], [
            'from_path.starts_with' => 'The "from" path must start with a / (e.g. /old-page).',
            'from_path.unique'      => 'A redirect for this path already exists.',
        ]);

        // Guard against an obvious self-redirect loop.
        $toPath = Redirect::normalizePath(parse_url($validated['to_url'], PHP_URL_PATH) ?? $validated['to_url']);
        if (! str_contains($validated['to_url'], '://') && $toPath === $validated['from_path']) {
            throw ValidationException::withMessages([
                'to_url' => 'The destination cannot be the same as the "from" path.',
            ]);
        }

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
