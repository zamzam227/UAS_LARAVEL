<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas peran. Pemakaian di route: ->middleware('role:penjual,admin')
 * - Permintaan API   : 403 JSON.
 * - Halaman biasa    : kembali ke beranda dengan pesan.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user && in_array($user->role, $roles, true)) {
            return $next($request);
        }

        $message = in_array('penjual', $roles, true)
            ? 'Fitur ini khusus akun penjual.'
            : 'Anda tidak memiliki akses ke fitur ini.';

        if ($request->is('api/*') || $request->expectsJson()) {
            abort(403, $message);
        }

        return redirect()->route('home')->with('error', $message);
    }
}
