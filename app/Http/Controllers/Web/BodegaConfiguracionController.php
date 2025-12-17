<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bodega;
use App\Models\BodegaCelda;
use App\Models\BodegaFila;
use App\Models\BodegaElemento;
use App\Models\Pasillo;
use App\Models\Bloque;
use App\Models\Modulo;
use App\Models\Nivel;
use App\Models\ConfiguracionBodega;
use Illuminate\Support\Facades\DB;

class BodegaConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return redirect()->route('bodegas.index');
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
    public function pasarbodegaproduccion(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($request,$mensaje,$validar) {
                $idBodega = $request->idBodega;
             
                $listaBodega = Bodega::where('estado','=',1)
                ->where('eliminado','=',0)
                ->where('id','=',$idBodega)
                ->first();
                $listaBodega->produccion = 1;
                $listaBodega->save();

                $mensaje = "Bodega pasada a producción exitosamente";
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
                $idBodega = $request->idBodega;
                $identificadorElemento = $request->identificadorElemento;
                $arrayCeldasGuardar = $request->arrayCeldasGuardar;
                $listaBodega = Bodega::where('id','=',$idBodega)
                ->where('eliminado','=',0)
                ->first();
                if($listaBodega == null){
                    $mensaje = "La bodega seleccionada no existe";
                }else if($listaBodega->produccion == true){
                     $mensaje = "La bodega seleccionada está en producción, por lo tanto no puede ser modificada";
                }else{
                    $listaBodegaElemento = BodegaElemento::where('identificadorElemento','=',$identificadorElemento)
                    ->where('eliminado','=',0)
                    ->first();
                    if($listaBodegaElemento == null){
                         $mensaje = "Selecciona un elemento válido"; 
                    }else{
                        $idBodegaElemento = $listaBodegaElemento->id;
                        if($identificadorElemento == 1){
                            $idPasillo = $request->idPasillo;
                             $listaPasillo = Pasillo::where('id','=',$idPasillo)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();
                            $numeroPasillo = $listaPasillo->numeroPasillo;
                            BodegaCelda::whereIn('id',$arrayCeldasGuardar)->update(['idBodegaElemento' => $idBodegaElemento,'idModuloInicial' => null]);
                            $listaBodegaCelda = BodegaCelda::whereIn('id',$arrayCeldasGuardar)->get();
                            
                            $numeroBodega = $listaBodega->numeroBodega;
                            $arrayConfiguracionBodega = [];
                            foreach($listaBodegaCelda as $keyCelda=>$valueCelda){
                                $idModulo = null;
                                $ubicacionMatriz = $valueCelda->fila.'x'.$valueCelda->columna;
                                $codigo = 'P'.$numeroPasillo;
                                $obj = [
                                    'idBodega'=>$idBodega,
                                    'idBodegaCelda'=>$valueCelda->id,
                                    'idPasillo'=>$idPasillo,
                                    'idBloque'=>null,
                                    'idModulo'=>null,
                                    'idNivel'=>null,
                                    'codigo'=>$codigo,
                                    'ubicacionMatriz'=>$ubicacionMatriz,
                                    'estado'=>1,
                                    'eliminado'=>0,
                                    'created_at'=>now(),
                                    'updated_at'=>now(),

                                ];
                                array_push($arrayConfiguracionBodega,$obj);
                                
                            }

                            ConfiguracionBodega::insert($arrayConfiguracionBodega);


                            $mensaje = "Pasillo guardado exitosamente";
                            $validar = true;

                          
                        }else if($identificadorElemento == 2){
                            
                            $numeroBodega = $listaBodega->numeroBodega;


                            $idPasillo = $request->idPasillo;
                            $listaPasillo = Pasillo::where('id','=',$idPasillo)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();
                            $numeroPasillo = $listaPasillo->numeroPasillo;

                            $idBloque = $request->idBloque;
                            $listaBloque = Bloque::where('id','=',$idBloque)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();
                            $letraBloque = $listaBloque->letraBloque;

                            $idModuloInicial = $request->idModulo;



                          /*  BodegaCelda::whereIn('id',$arrayCeldasGuardar)->update(['idBodegaElemento' => $idBodegaElemento])
                            ->update(['idModuloInicial' => $idModulo]);*/
                            
                            $listaBodegaCeldaUtilizadas = ConfiguracionBodega::join('bodega_celdas','configuracion_bodegas.idBodegaCelda','bodega_celdas.id')
                            ->where('configuracion_bodegas.idPasillo','=',$idPasillo)
                            ->where('configuracion_bodegas.idBodega','=',$idBodega)
                            ->where('configuracion_bodegas.idBloque','=',$idBloque)
                            ->where('configuracion_bodegas.eliminado','=',0)
                            ->where('configuracion_bodegas.estado','=',1)
                            ->select('bodega_celdas.id','bodega_celdas.fila','bodega_celdas.columna')
                            ->groupBy('bodega_celdas.id','bodega_celdas.fila','bodega_celdas.columna')
                            ->get();

                            $listaBodegaCelda = BodegaCelda::select('bodega_celdas.id','bodega_celdas.fila','bodega_celdas.columna')
                            ->whereIn('id',$arrayCeldasGuardar)
                            ->where('bodega_celdas.eliminado','=',0)
                            ->where('bodega_celdas.estado','=',1)
                            ->get();

                            $listaBodegaCeldaFinal = $listaBodegaCeldaUtilizadas->concat($listaBodegaCelda)->sortBy('id')->values()->all();

                            $totalCeldas = count($listaBodegaCeldaFinal);
                            $listaModulos = Modulo::where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->where('id','>=',$idModuloInicial)
                            ->take($totalCeldas)
                            ->get();
                            $totaModulos = $listaModulos->count();
                            if($totaModulos < $totalCeldas){
                                $mensaje = "Al parecer en este bloque hay ".$totalCeldas." y ".$totaModulos." módulos, por lo tanto no se pueden asignar";
                            }else{
                                /*BodegaCelda::whereIn('id',$arrayCeldasGuardar)->update(['idBodegaElemento' => $idBodegaElemento,'idModuloInicial' => $idModulo]);*/

                                $listaNiveles = Nivel::where('estado','=',1)
                                ->where('eliminado','=',0)
                                ->get();

                                $arrayConfiguracionBodega = [];
                                 foreach($listaBodegaCeldaFinal as $keyCelda=>$valueCelda){
                                    $idBodegaCelda = $valueCelda->id;
                                    $idModulo = $listaModulos[$keyCelda]->id;
                                    $letraModulo = $listaModulos[$keyCelda]->letraModulo;
                                    $ubicacionMatriz = $valueCelda->fila.'x'.$valueCelda->columna;

                                    BodegaCelda::where('id','=',$idBodegaCelda)->update(['idBodegaElemento' => $idBodegaElemento,'idModuloInicial' => $idModuloInicial]);
                                    foreach($listaNiveles as $keyNivel=>$valueNivel){
                                        $idNivel = $valueNivel->id;
                                        $codigo = 'P'.$numeroPasillo.'B'.$letraBloque.'M'.$letraModulo.$valueNivel->numeroNivel;
                                        $listaConfiguracionBodegaModificar = ConfiguracionBodega::where('idBodega',$idBodega)
                                        ->where('idBodegaCelda','=',$idBodegaCelda)
                                        ->where('idNivel','=',$idNivel)
                                        ->where('estado','=',1)
                                        ->where('eliminado','=',0)
                                        ->first();
                                        if($listaConfiguracionBodegaModificar != null){
                                            $listaConfiguracionBodegaModificar->idModulo = $idModulo;
                                            $listaConfiguracionBodegaModificar->codigo = $codigo;
                                            $listaConfiguracionBodegaModificar->ubicacionMatriz = $ubicacionMatriz;
                                            $listaConfiguracionBodegaModificar->save();
                                        }else{
                                            $obj = [
                                                'idBodega'=>$idBodega,
                                                'idBodegaCelda'=>$idBodegaCelda,
                                                'idPasillo'=>$idPasillo,
                                                'idBloque'=>$idBloque,
                                                'idModulo'=>$idModulo,
                                                'idNivel'=>$valueNivel->id,
                                                'codigo'=>$codigo,
                                                'ubicacionMatriz'=>$ubicacionMatriz,
                                                'estado'=>1,
                                                'eliminado'=>0,
                                                'created_at'=>now(),
                                                'updated_at'=>now(),

                                            ];
                                            array_push($arrayConfiguracionBodega,$obj); 
                                        }
                                    }
                                 }

                                ConfiguracionBodega::insert($arrayConfiguracionBodega);
                                $mensaje = "Bloque guardado exitosamente";
                                $validar = true;
                            }
                           
                        }else{
                            $mensaje = "Selecciona un elemento válido"; 
                        } 
                    }
                }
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
    public function obtenerbodegaconfiguracion(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $idBodega = $request->idBodega;
            $listaBodega = Bodega::where('id','=',$idBodega)
            ->where('eliminado','=',0)
            ->first();
            $listaBodegaFila = BodegaFila::where('idBodega','=',$idBodega)
            ->where('eliminado','=',0)
            ->get();
            $listaBodegaCelda = BodegaCelda::where('bodega_celdas.idBodega','=',$idBodega)
            ->leftjoin('bodega_elementos','bodega_celdas.idBodegaElemento','bodega_elementos.id')
            ->select('bodega_celdas.*','bodega_elementos.descripcionElemento','bodega_elementos.colorFondo','bodega_elementos.colorLetra','bodega_elementos.identificadorElemento')
            ->where('bodega_celdas.eliminado','=',0)
            ->get();
            $listaConfiguracionBodega = ConfiguracionBodega::leftjoin('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->leftjoin('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->leftjoin('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->select('configuracion_bodegas.idBodega','configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo','configuracion_bodegas.ubicacionMatriz','pasillos.descripcionPasillo','pasillos.numeroPasillo','bloques.descripcionBloque','bloques.letraBloque','modulos.descripcionModulo','modulos.letraModulo')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('configuracion_bodegas.idBodega','configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo','configuracion_bodegas.ubicacionMatriz','pasillos.descripcionPasillo','pasillos.numeroPasillo','bloques.descripcionBloque','bloques.letraBloque','modulos.descripcionModulo','modulos.letraModulo')
            ->get();
            $arrayBodega = [];
            foreach ($listaBodegaFila as $key=>$value){
                $idFila = $value->id;
                $listaBodegaCeldaFiltro = $listaBodegaCelda->where('idBodegaFila','=',$idFila);
                $arrayCelda = [];
                foreach ($listaBodegaCeldaFiltro as $keyCelda=>$valueCelda){
                    array_push($arrayCelda,$valueCelda);
                }
                $obj = [
                    'idFila'=>$value->id,
                    'fila'=>$value->fila,
                    'celdas'=>$arrayCelda
                ];
                array_push($arrayBodega,$obj);

            }
            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaBodega'=>$listaBodega,
                'listaConfiguracionBodega'=>$listaConfiguracionBodega,
                'listaBodegaCelda'=>$arrayBodega,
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
    public function show($id)
    {
        $listaBodega = Bodega::where('id','=',$id)
        ->where('eliminado','=',0)
        ->first();
        if($listaBodega == null){
            return redirect()->route('bodegas.index');
        }else{
            $listaBodegaElemento = BodegaElemento::where('eliminado','=',0)
            ->where('estado','=',1)
            ->get();
            $listaPasillos = Pasillo::where('estado','=',1)
            ->where('eliminado','=',0)
            ->get();
             $listaBloques = Bloque::where('estado','=',1)
            ->where('eliminado','=',0)
            ->get();

            $listaModulos = Modulo::where('estado','=',1)
            ->where('eliminado','=',0)
            ->orderBy('letraModulo')
            ->get();
            $arrayRetorno = [
                'listaModulos'=>$listaModulos,
                'listaBodega'=>$listaBodega,
                'listaBodegaElemento'=>$listaBodegaElemento,
                'listaPasillos'=>$listaPasillos,
                'listaBloques'=>$listaBloques,
            ];
            return view('web.bodegas.bodegaconfiguracion')->with('arrayRetorno',$arrayRetorno);
        }

        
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
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($id,$request,$mensaje,$validar) {
                $listaBodega = Bodega::where('id','=',$id)
                ->where('eliminado','=',0)
                ->first();
                if($listaBodega->produccion == true){
                     $mensaje = "La bodega seleccionada está en producción, por lo tanto no puede ser modificada";
                }else{


                    $arrayCeldasEliminar = $request->arrayCeldasEliminar;
                    
                    
                    
                    $listaPasilloBloque = ConfiguracionBodega::join('bodegas','configuracion_bodegas.idBodega','bodegas.id')
                    ->join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
                    ->join('bodega_celdas','configuracion_bodegas.idBodegaCelda','bodega_celdas.id')
                    ->leftjoin('bloques','configuracion_bodegas.idBloque','bloques.id')
                    ->where('configuracion_bodegas.idBodega',$id)
                    ->whereIn('configuracion_bodegas.idBodegaCelda',$arrayCeldasEliminar)
                    ->select('configuracion_bodegas.idBodega','bodega_celdas.idModuloInicial','bodegas.numeroBodega','configuracion_bodegas.idPasillo','pasillos.numeroPasillo','configuracion_bodegas.idBloque','bloques.letraBloque')
                    ->groupBy('configuracion_bodegas.idBodega','bodega_celdas.idModuloInicial','bodegas.numeroBodega','configuracion_bodegas.idPasillo','pasillos.numeroPasillo','configuracion_bodegas.idBloque','bloques.letraBloque')
                    ->where('configuracion_bodegas.estado','=',1)
                    ->where('configuracion_bodegas.eliminado','=',0)
                    ->get();

                    
                   

                    $listaNiveles = Nivel::where('estado','=',1)
                    ->where('eliminado','=',0)
                    ->get();

                    ConfiguracionBodega::whereIn('idBodegaCelda',$arrayCeldasEliminar)->delete();
                    BodegaCelda::whereIn('id',$arrayCeldasEliminar)->update(['idBodegaElemento' => null,'idModuloInicial' => null]);
                    

                    foreach($listaPasilloBloque as $keyPasilloBloque=>$valuePasilloBloque){
                        $idPasillo = $valuePasilloBloque->idPasillo;
                        $idBloque = $valuePasilloBloque->idBloque;
                        $idModuloInicial = $valuePasilloBloque->idModuloInicial;
                        $numeroBodega = $valuePasilloBloque->numeroBodega;
                        $numeroPasillo = $valuePasilloBloque->numeroPasillo;
                        $letraBloque =  $valuePasilloBloque->letraBloque;
                        if($idBloque != null){



                             $listaConfiguracionBodega = ConfiguracionBodega::where('configuracion_bodegas.idBodega',$id)
                            ->where('configuracion_bodegas.idPasillo','=',$idPasillo)
                            ->where('configuracion_bodegas.idBloque','=',$idBloque)
                            ->where('configuracion_bodegas.estado','=',1)
                            ->where('configuracion_bodegas.eliminado','=',0)
                            ->select('configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo')
                            ->groupBy('configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo')
                            ->get();

                             $totalCeldas = count($listaConfiguracionBodega);
                             
                             $listaModulos = Modulo::where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->where('id','>=',$idModuloInicial)
                            ->take($totalCeldas)
                            ->get();
                            foreach ($listaConfiguracionBodega as $keyConfiguracionBodega=>$valueConfiguracionBodega){

                                $idModulo = $valueConfiguracionBodega->idModulo;
                                $idModuloNuevo = $listaModulos[$keyConfiguracionBodega]->id;
                                $letraModuloNuevo = $listaModulos[$keyConfiguracionBodega]->letraModulo;
                                
                                foreach($listaNiveles as $keyNivel=>$valueNivel){
                                    $idNivel = $valueNivel->id;
                                    $codigo = 'P'.$numeroPasillo.'B'.$letraBloque.'M'.$letraModuloNuevo.$valueNivel->numeroNivel;

                                    $listaConfiguracionBodegaModificar = ConfiguracionBodega::where('idBodega',$id)
                                    ->where('idPasillo','=',$idPasillo)
                                    ->where('idBloque','=',$idBloque)
                                    ->where('idModulo','=',$idModulo)
                                    ->where('idNivel','=',$idNivel)
                                    ->where('estado','=',1)
                                    ->where('eliminado','=',0)
                                    ->first();
                                    $listaConfiguracionBodegaModificar->idModulo = $idModuloNuevo;
                                    $listaConfiguracionBodegaModificar->idNivel = $idNivel;
                                    $listaConfiguracionBodegaModificar->codigo = $codigo;
                                    $listaConfiguracionBodegaModificar->save();

                                }
                            }
                        }
                    }
                    $mensaje = "Celdas eliminadas exitosamente";
                    $validar = true;
                }
                $arrayRetorno = [
                  //  'listaPasilloBloque'=>$listaPasilloBloque,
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
