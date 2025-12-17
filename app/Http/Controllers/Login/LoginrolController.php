<?php

namespace App\Http\Controllers\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RolUsuario;
use App\Models\DispositivoLogin;
use App\Models\Usuario;
use App\Models\RutaRol;
class LoginrolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(session('idUsuario')){
            if(session('idRolUsuario')){
                return redirect()->route('inicio.index');
            }else{
                $idUsuario = session('idUsuario');
                 $listaRolUsuario = RolUsuario::where('idUsuario','=',$idUsuario)
                ->join('rols','rol_usuarios.idRol','rols.id')
                ->select('rols.*','rol_usuarios.id as idRolUsuario')
                ->where('rol_usuarios.eliminado','=',0)
                ->where('rol_usuarios.estado','=',1)
                ->get();

                return view('login.loginrol')->with('listaRolUsuario',$listaRolUsuario);
            } 
        }else{
            return redirect()->route('login.index');
        }
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mensaje = "Error interno del sistema";
        $validar = false;
        
        try{
            if(session('idUsuario')){

                $idUsuario = session('idUsuario');
                $idRolUsuario = $request->idRolUsuario;
         
                $listaUsuario = Usuario::where('id','=',$idUsuario)
                ->where('eliminado','=',0)
                ->first();
                if($listaUsuario == null){
                    $mensaje ="Usuario o clave no son correctos";
                }else if($listaUsuario->estado == 0){
                    $mensaje ="Su cuenta ha sido deshabilitada";
                }else{
               

                
                    $listaRolUsuario = RolUsuario::join('rols','rol_usuarios.idRol','rols.id')
                    ->select('rols.*','rol_usuarios.id as idRolUsuario')
                    ->where('rol_usuarios.id','=',$idRolUsuario)
                    ->where('rol_usuarios.idUsuario','=',$idUsuario)
                    ->where('rol_usuarios.eliminado','=',0)
                    ->where('rol_usuarios.estado','=',1)
                    ->first();

                    if($listaRolUsuario->count() == 0){
                        $mensaje ="Al parecer no tienes asignado el rol seleccionado";
                    }else{
                        $idRol = $listaRolUsuario->id;
                        $listaRutas = RutaRol::join('rutas','ruta_rols.idRuta','rutas.id')
                        ->join('tipo_aplicacions','rutas.idTipoAplicacion','tipo_aplicacions.id')
                        ->select('rutas.*')
                        ->where('ruta_rols.idRol','=',$idRol)
                        ->where('tipo_aplicacions.identificadorAplicacion','=',1)
                        ->where('ruta_rols.estado','=',1)
                        ->where('ruta_rols.eliminado','=',0)
                        ->get();
                        

                        session([
                            'idRolUsuario'=>$listaRolUsuario->idRolUsuario,
                            'identificadorRol' => $listaRolUsuario->identificadorRol,
                            'descripcionRol'=>$listaRolUsuario->descripcionRol,
                            'rutas'=>$listaRutas
                        ]);
                        $mensaje = "Sesión iniciada correctamente";
                        $validar = true;
                    }
                }
                
            } 
        } catch (\Exception $e) {
            $mensaje = $e->getMessage();
        }   
        return response()->json([
            'mensaje'=>$mensaje,
            'validar'=>$validar
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
