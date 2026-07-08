<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequierePerfilCompleto
{
    /**
     * Obliga a completar los datos fisicos/deportivos del perfil antes de usar
     * el resto de la app. Hace falta sobre todo para las altas por login social
     * (Google, etc.), que no traen estos datos del proveedor.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario) {
            $perfil = $usuario->perfil;
            $incompleto = ! $perfil
                || ! $perfil->edad
                || ! $perfil->altura
                || ! $perfil->genero
                || ! $perfil->nivel_actividad;

            if ($incompleto && ! $request->routeIs('perfil.completar')) {
                return redirect('/completar-perfil');
            }
        }

        return $next($request);
    }
}
