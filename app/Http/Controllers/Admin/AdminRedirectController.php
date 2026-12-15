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

        // Loop/chain guards (only for same-site targets; external https:// targets can't loop here).
        if (! str_contains($validated['to_url'], '://')) {
            $toPath = Redirect::normalizePath(parse_url($validated['to_url'], PHP_URL_PATH) ?? $validated['to_url']);

            // 1) Direct self-loop: /a -> /a.
            if ($toPath === $validated['from_path']) {
                throw ValidationException::withMessages([
                    'to_url' => 'The destination cannot be the same as the "from" path.',
                ]);
            }

            // 2) Chain/cycle: the destination is itself an active redirect source
            //    (e.g. /a -> /b while /b -> /c), which would bounce visitors
            //    through multiple hops or into a loop. Point straight to the
            //    final URL instead.
            $targetIsSource = Redirect::where('is_active', true)
                ->where('from_path', $toPath)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists();
            if ($targetIsSource) {
                throw ValidationException::withMessages([
                    'to_url' => 'The destination "' . $toPath . '" is itself redirected elsewhere, which would create a redirect chain or loop. Point this straight to the final URL.',
                ]);
            }

            // 3) Upstream chain: another active redirect already points AT this
            //    new source (e.g. /x -> /a exists while we add /a -> /b), which
            //    would make /x hop twice. Compared path-normalized in PHP so a
            //    target stored with/without a trailing slash still matches.
            $sourceIsTarget = Redirect::where('is_active', true)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->get(['to_url'])
                ->contains(function ($r) use ($validated) {
                    if (str_contains((string) $r->to_url, '://')) {
                        return false;
                    }
                    return Redirect::normalizePath(parse_url($r->to_url, PHP_URL_PATH) ?? $r->to_url) === $validated['from_path'];
                });
            if ($sourceIsTarget) {
                throw ValidationException::withMessages([
                    'from_path' => 'Another active redirect already points to "' . $validated['from_path'] . '", so redirecting it again would create a chain. Update that rule to point at the final URL instead.',
                ]);
            }
        }

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
