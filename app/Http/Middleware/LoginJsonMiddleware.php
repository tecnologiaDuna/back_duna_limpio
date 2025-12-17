<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LoginJsonMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        if(session('idUsuario')){
            if(session('idRolUsuario')){
                return $next($request);
            }else{
                if($request->tipoPeticion){
                    $mensaje = "Al parecer no has iniciado sesión, por favor recarga la página";
                }else{
                    return redirect()->route('loginrol.index');
                }
                
            }
        }else{
            if($request->tipoPeticion){
                $mensaje = "Al parecer no has iniciado sesión, por favor recarga la página";
            }else{
                return redirect()->route('login.index');
            }
        }
        return response()->json([
            'mensaje'=>$mensaje,
            'validar'=>$validar
        ]);

    }
}
