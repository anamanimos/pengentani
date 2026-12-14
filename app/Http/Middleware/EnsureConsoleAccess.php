<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsoleAccess
{
    /**
     * Block investor accounts (including impersonated investor sessions) from /console/*.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('console/users/stop-impersonate')) {
            return $next($request);
        }

        $user = $request->user();

        if ($user && $user->isInvestor()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak untuk akun investor.'], 403);
            }

            return redirect('/dashboard');
        }

        return $next($request);
    }
}
