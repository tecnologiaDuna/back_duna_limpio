<?php

namespace App\Http\Controllers\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\DispositivoLogin;
use App\Models\RolUsuario;
use App\Models\RutaRol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

use Illuminate\Support\Facades\Cookie;
class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(session('idUsuario')){
            return redirect()->route('loginrol.index');
        }else{
            return view('login.login');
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
            $bowserName = $request->bowserName;
            $bowserVersion = $request->bowserVersion;
            $descripcionDispositivo = $bowserName." ".$bowserVersion;
            $usuario = $request->usuario;
            $clave = $request->clave;
            $listaUsuario = Usuario::where('usuario','=',$usuario)
            ->where('eliminado','=',0)
            ->first();

             

            
            if($listaUsuario == null){
                $mensaje ="Usuario o clave no son correctos";
            }else if($listaUsuario->estado == 0){
                $mensaje ="Su cuenta ha sido deshabilitada";
            }else if(!Hash::check($clave, $listaUsuario->clave)){
                $mensaje ="Usuario o clave no son correctos";
            }else{
                $idUsuario = $listaUsuario->id;
               

                
                $listaRolUsuario = RolUsuario::where('idUsuario','=',$idUsuario)
                ->join('rols','rol_usuarios.idRol','rols.id')
                ->select('rols.*','rol_usuarios.id as idRolUsuario')
                ->where('rol_usuarios.eliminado','=',0)
                ->where('rol_usuarios.estado','=',1)
                ->get();

                if($listaRolUsuario->count() == 0){
                    $mensaje ="Al parecer no tienes roles asignados";
                }else{
                    $fechaActual = date('Ymdhis');
                    $tokenLogin = $fechaActual.$this->generaraleatorio(6);
                    $valCookie = Cookie::get('idDispositivo');
                    if($valCookie == null){
                        $tokenCookieNavegador = $fechaActual.$this->generaraleatorio(6);
                        Cookie::queue('idDispositivo', $tokenCookieNavegador, 525600);
                        $objDispositivoLogin = new DispositivoLogin();
                        $objDispositivoLogin->idUsuario = $idUsuario;
                        $objDispositivoLogin->descripcionDispositivo = $descripcionDispositivo;
                        $objDispositivoLogin->mac = $tokenCookieNavegador;
                        $objDispositivoLogin->imei = $tokenCookieNavegador;
                        $objDispositivoLogin->tokenLogin = $tokenLogin;
                        $objDispositivoLogin->estado = 1;
                        $objDispositivoLogin->eliminado = 0;
                        $objDispositivoLogin->save();
                    }else{
                        $tokenCookieNavegador = $fechaActual.$this->generaraleatorio(6);
                        Cookie::queue('idDispositivo', $tokenCookieNavegador, 525600);
                        $listaDispositivoLogin = DispositivoLogin::where('idUsuario','=',$idUsuario)
                        ->where('mac','=',$valCookie)->first();
                        if($listaDispositivoLogin == null){
                            $objDispositivoLogin = new DispositivoLogin();
                            $objDispositivoLogin->idUsuario = $idUsuario;
                            $objDispositivoLogin->descripcionDispositivo = $descripcionDispositivo;
                            $objDispositivoLogin->mac = $tokenCookieNavegador;
                            $objDispositivoLogin->imei = $tokenCookieNavegador;
                            $objDispositivoLogin->tokenLogin = $tokenLogin;
                            $objDispositivoLogin->estado = 1;
                            $objDispositivoLogin->eliminado = 0;
                            $objDispositivoLogin->save();
                        }else{
                            $listaDispositivoLogin->mac = $tokenCookieNavegador;
                            $listaDispositivoLogin->imei = $tokenCookieNavegador;
                            $listaDispositivoLogin->tokenLogin = $tokenLogin;
                            $listaDispositivoLogin->estado = 1;
                            $listaDispositivoLogin->eliminado = 0;
                            $listaDispositivoLogin->save();
                        }
                    }
                    $rutaFoto = asset('img/user.png');
                    if($listaUsuario->rutaFoto != ""){
                        $rutaFoto = asset($listaUsuario->rutaFoto);
                    }
                     session([
                        'idUsuario' => $idUsuario,
                        'tokenLogin' => $tokenLogin,
                        'nombres'=>$listaUsuario->nombres,
                        'fotoPerfil'=>$rutaFoto
                    ]);
                    if($listaRolUsuario->count() == 1){
                        $idRol = $listaRolUsuario[0]->id;
                        $listaRutas = RutaRol::join('rutas','ruta_rols.idRuta','rutas.id')
                        ->join('tipo_aplicacions','rutas.idTipoAplicacion','tipo_aplicacions.id')
                        ->select('rutas.*')
                        ->where('ruta_rols.idRol','=',$idRol)
                        ->where('tipo_aplicacions.identificadorAplicacion','=',1)
                        ->where('ruta_rols.estado','=',1)
                        ->where('ruta_rols.eliminado','=',0)
                        ->get();

                        session([
                            'idRolUsuario'=>$listaRolUsuario[0]->idRolUsuario,
                            'identificadorRol' => $listaRolUsuario[0]->identificadorRol,
                            'descripcionRol'=>$listaRolUsuario[0]->descripcionRol,
                            'rutas'=>$listaRutas
                        ]);
                        $mensaje = "Sesión iniciada correctamente";
                        $validar = true;
                    }else{
                        $mensaje = "Redireccionando...";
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

    public function generaraleatorio($length) {
        $characters = '0123456789ABCDEF';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    } 
    public function generaraleatorionumerico($length) {
        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    } 

    public function cerrarsesion(){

        if(session('idUsuario')){
            session()->forget('idUsuario');
            session()->forget('tokenLogin');
            session()->forget('nombres');
            session()->forget('fotoPerfil');
            session()->forget('idRolUsuario');
            session()->forget('identificadorRol');
            session()->forget('descripcionRol');
            session()->forget('rutas');
            return redirect()->route('login.index');
        }else{
            return redirect()->route('login.index');
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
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
        
    }
}
