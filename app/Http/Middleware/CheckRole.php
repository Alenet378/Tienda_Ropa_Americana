<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Verifica que el usuario autenticado tenga uno de los rol_id permitidos.
     * Uso en rutas: ->middleware('role:1,3')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Convertimos los parámetros de ruta ('1', '3') a enteros para comparar estricto
        $rolesPermitidos = array_map('intval', $roles);

        if (!in_array((int) Auth::user()->rol_id, $rolesPermitidos, true)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}