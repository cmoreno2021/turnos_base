<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Hash;

use Closure;

class PrimerLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $usuario = $request->user();
        $pass = $usuario->password;

        if (Hash::check('F91F0', $pass)) {
            return redirect()->action('UsuariosController@cambiarPass')->withErrors('Debe cambiar su contraseña para continuar.');
        }

        return $next($request);
    }
}
