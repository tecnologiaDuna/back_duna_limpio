<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\RutaRol;
use App\Models\Ruta;
use App\Models\TipoAplicacion;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listaRoles = Rol::where('estado','=',1)
        ->where('eliminado','=',0)
        ->get();

        $listaTipoAplicacion = TipoAplicacion::where('estado','=',1)
        ->where('eliminado','=',0)
        ->get();

        $arrayRetorno = [
            'listaRoles'=>$listaRoles,
            'listaTipoAplicacion'=>$listaTipoAplicacion,
        ];


        return view('web.roles.roles')->with('arrayRetorno',$arrayRetorno);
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
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($request,$mensaje,$validar) {
                
                $idRol = $request->idRol;
                $idTipoAplicacion = $request->idTipoAplicacion;
                $arrayRutasGuardar = [];
                if($request->arrayRutasGuardar){
                    $arrayRutasGuardar = $request->arrayRutasGuardar;
                }

                $listaRol = Rol::where('id','=',$idRol)
                ->where('eliminado','=',0)
                ->first();

                $listaTipoAplicacion = TipoAplicacion::where('id','=',$idTipoAplicacion)
                ->where('eliminado','=',0)
                ->first();

                $identificadorRol = $listaRol->identificadorRol;

                $identificadorAplicacion = $listaTipoAplicacion->identificadorAplicacion;

                $listaRutaRol = [];
                if($identificadorRol == 1 && $identificadorAplicacion == 1){
                    $listaRutaRol = RutaRol::join('rutas','ruta_rols.idRuta','rutas.id')
                    ->where('ruta_rols.idRol','=',$idRol)
                    ->where('rutas.idTipoAplicacion','=',$idTipoAplicacion)
                    ->where('ruta_rols.eliminado','=',0)
                    ->where('ruta_rols.estado','=',1)
                    ->where('rutas.identificadorRuta','!=',1)
                    ->where('rutas.identificadorRuta','!=',2)
                    ->select('ruta_rols.*')
                    ->get();
                }else{
                    $listaRutaRol = RutaRol::join('rutas','ruta_rols.idRuta','rutas.id')
                    ->where('ruta_rols.idRol','=',$idRol)
                    ->where('rutas.idTipoAplicacion','=',$idTipoAplicacion)
                    ->where('ruta_rols.eliminado','=',0)
                    ->where('ruta_rols.estado','=',1)
                    ->select('ruta_rols.*')
                    ->get();
                }
                
                $arrayRutaRolEliminar = [];
                foreach($listaRutaRol as $value){
                    array_push($arrayRutaRolEliminar,$value->id);
                }
                RutaRol::whereIn('id',$arrayRutaRolEliminar)->update(['eliminado'=>1]);

           
                foreach ($arrayRutasGuardar as $key=>$idRuta){
                    $listaRutaRolGuardar = RutaRol::where('idRuta','=',$idRuta)
                    ->where('idRol','=',$idRol)
                    ->first();
                    if($listaRutaRolGuardar != null){
                        $listaRutaRolGuardar->eliminado = 0;
                        $listaRutaRolGuardar->save();
                    }else{
                        $objRutaRol = new RutaRol();
                        $objRutaRol->idRuta = $idRuta;
                        $objRutaRol->idRol =  $idRol;
                        $objRutaRol->estado = 1;
                        $objRutaRol->eliminado = 0;
                        $objRutaRol->save();
                    }

                }





                $mensaje = "Rutas guardadas exitosamente";
                $validar = true;
            
                $arrayRetorno = [
                    'mensaje' =>$mensaje,
                    'validar'=>$validar,
                ];
                return $arrayRetorno;
            });

            $mensaje = $result;
            return response()->json($result);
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
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {

            $listaRol = Rol::where('id','=',$id)
            ->where('eliminado','=',0)
            ->first();
            $identificadorRol = $listaRol->identificadorRol;
            $listaRutas = Ruta::join('tipo_aplicacions','rutas.idTipoAplicacion','tipo_aplicacions.id')
            ->where('rutas.eliminado','=',0)
                ->where('rutas.estado','=',1)
               // ->where('tipo_aplicacions.identificadorAplicacion','=',1)
                ->select('rutas.*','tipo_aplicacions.identificadorAplicacion')
                ->get();
            $arrayRutaRol = [];
            foreach($listaRutas as $key=>$value){

                $idRuta =  $value->id;
                $listaRutaRol = RutaRol::where('idRol','=',$id)
                ->where('idRuta','=',$idRuta)
                ->where('eliminado','=',0)
                ->where('estado','=',1)
                ->first();
                $validarRutaAsignada = false;

                if($listaRutaRol != null){
                    $validarRutaAsignada = true;
                }
                $obj = [
                    'validarRutaAsignada'=>$validarRutaAsignada,
                    'idRuta'=>$idRuta,
                    'descripcionRuta'=>$value->descripcionRuta,
                    'icon'=>$value->icon,
                    'identificadorRuta'=>$value->identificadorRuta,
                    'identificadorRol'=>$identificadorRol,
                    'idTipoAplicacion'=>$value->idTipoAplicacion,
                    'identificadorAplicacion'=>$value->identificadorAplicacion
                ];
                array_push($arrayRutaRol,$obj);
            }

            $mensaje = "";
            $validar = true;

            return response()->json([
                'arrayRutaRol'=>$arrayRutaRol,
                'mensaje'=>$mensaje,
                'validar'=>$validar
            ]);


        } catch (\Exception $e) {
            $mensaje = $e->getMessage();
        }
        return response()->json([
            'mensaje'=>$mensaje,
            'validar'=>$validar
        ]);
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
