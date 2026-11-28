<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Uso: ->middleware(RolMiddleware::class.':administrador')  o  ':cajero' */
class RolMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        if (! $u || $u->estado !== 'activo' || ! in_array($u->rol, $roles, true)) {
            abort(403, 'No tienes permiso para esta acción.');
        }
        return $next($request);
    }
}
