<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOrTeacher
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->can('admin.access.view') && (!method_exists($user, 'hasRole') || !$user->hasRole('siswa'))) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Fitur ini hanya untuk guru dan administrator.');
    }
}
