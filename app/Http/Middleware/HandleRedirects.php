<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HandleRedirects
{
    /**
     * Issue an admin-managed 301/302 for a matching path. Runs before routing
     * so it also catches URLs that no longer have a route. Inert unless an
     * active redirect exists for the exact (normalized) path.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $path = Redirect::normalizePath($request->path());

        // Never shadow the admin panel.
        if ($path === '/admin' || str_starts_with($path, '/admin/')) {
            return $next($request);
        }

        $map = Redirect::activeMap();
        if (! isset($map[$path])) {
            return $next($request);
        }

        $rule   = $map[$path];
        $target = $rule['to'];

        // Loop guard: skip if the target resolves to the same path.
        $targetPath = Redirect::normalizePath(parse_url($target, PHP_URL_PATH) ?? $target);
        if ($targetPath === $path && ! str_contains($target, '://')) {
            return $next($request);
        }

        // Best-effort hit counter (never blocks the redirect).
        try {
            DB::table('redirects')->where('id', $rule['id'])->increment('hits');
        } catch (\Throwable $e) {
            // ignore
        }

        return redirect($target, $rule['status']);
    }
}
