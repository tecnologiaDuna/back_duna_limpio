<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bodega;
use Illuminate\Support\Facades\DB;
use App\Models\BodegaFila;
use App\Models\BodegaCelda;

class BodegaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('web.bodegas.bodegas');
    }

    public function obtenerbodegas(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $listaBodegas = Bodega::where('eliminado','=',0)
            ->orderBy('id','desc')
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaBodegas'=>$listaBodegas,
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
                $nombreBodega = trim($request->nombreBodega);
                $numeroBodega = $request->numeroBodega;
                $filas = $request->filas;
                $columnas = $request->columnas;
                $listaBodega = Bodega::where('descripcionBodega','=',$nombreBodega)
                ->where('numeroBodega','=',$numeroBodega)
                ->where('eliminado','=',0)
                ->first();
                if($listaBodega != null){
                    $mensaje = "Ya existe una bodega llamada: ".$nombreBodega." con el número: ".$numeroBodega;
                }else{
                    $objBodega = new Bodega();
                    $objBodega->descripcionBodega = $nombreBodega;
                    $objBodega->numeroBodega = $numeroBodega;
                    $objBodega->filas = $filas;
                    $objBodega->columnas = $columnas;
                    $objBodega->produccion = 0;
                    $objBodega->estado = 1;
                    $objBodega->eliminado = 0;
                    $objBodega->save();
                    $contador = 1;
                    $arrayBodega = [];
                    for($i=1;$i<=$filas;$i++){
                        $objBodegaFila = new BodegaFila();
                        $objBodegaFila->idBodega = $objBodega->id;
                        $objBodegaFila->fila = $i;
                        $objBodegaFila->estado = 1;
                        $objBodegaFila->eliminado = 0;
                        $objBodegaFila->save();
                        $idBodegaFila = $objBodegaFila->id;
                        for($j=1;$j<=$columnas;$j++){
                            $obj = [
                                'idBodega' =>$objBodega->id,
                                'idBodegaFila'=>$idBodegaFila,
                                'idModuloInicial'=>null,
                                'idBodegaElemento'=>null,
                                'contador'=>$contador,
                                'fila'=>$i,
                                'columna'=>$j,
                                'estado'=>1,
                                'eliminado'=>0,
                                'created_at'=>now(),
                                'updated_at'=>now(),
                            ];
                            array_push($arrayBodega, $obj);
                            $contador++;
                        }
                    }
                    BodegaCelda::insert($arrayBodega);
                    $mensaje = "Bodega guardada exitosamente";
                    $validar = true;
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
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($id,$request,$mensaje,$validar) {
                $nombreBodega = $request->nombreBodega;
                $numeroBodega = $request->numeroBodega;
                $filas = $request->filas;
                $columnas = $request->columnas;
                $listaBodega = Bodega::where('id','=',$id)
                ->where('eliminado','=',0)
                ->first();
                if($listaBodega == null){
                    $mensaje = "La bodega seleccionada no existe, por favor recarga la página";
                }else if($listaBodega->produccion == true){
                     $mensaje = "La bodega seleccionada está en producción, por lo tanto no puede ser modificada";
                }else{

                    $listaBodega->descripcionBodega = $nombreBodega;
                    $listaBodega->numeroBodega = $numeroBodega;
                    $listaBodega->filas = $filas;
                    $listaBodega->columnas = $columnas;
                    $listaBodega->save();

                    $contador = 1;
                    $arrayBodega = [];
                    BodegaFila::where('idBodega','=',$id)->update(['eliminado' => 1]);
                    BodegaCelda::where('idBodega','=',$id)->update(['eliminado' => 1]);
            
                    for($i=1;$i<=$filas;$i++){
                        $listaBodegaFila = BodegaFila::where('idBodega','=',$id)
                        ->where('fila','=',$i)
                        ->where('estado','=',1)
                        ->first();
                        if($listaBodegaFila != null){
                            $idBodegaFila = $listaBodegaFila->id;
                            if($listaBodegaFila->eliminado == 1){
                                $listaBodegaFila->eliminado = 0;
                                $listaBodegaFila->save();
                            }
                            for($j=1;$j<=$columnas;$j++){
                                $listaBodegaCelda = BodegaCelda::where('idBodega','=',$id)
                                ->where('idBodegaFila','=',$idBodegaFila)
                                ->where('fila','=',$i)
                                ->where('columna','=',$j)
                                ->where('estado','=',1)
                                ->first();
                                if($listaBodegaCelda != null){
                                    if($listaBodegaCelda->eliminado == 1){
                                        $listaBodegaCelda->contador = $contador;
                                        $listaBodegaCelda->eliminado = 0;
                                        $listaBodegaCelda->save();
                                    }
                                }else{
                                    $objBodegaCelda = new BodegaCelda();
                                    $objBodegaCelda->idBodega = $id;
                                    $objBodegaCelda->idBodegaFila = $idBodegaFila;
                                    $objBodegaCelda->idModuloInicial = null;
                                    $objBodegaCelda->idBodegaElemento = null;
                                    $objBodegaCelda->contador = $contador;
                                    $objBodegaCelda->fila = $i;
                                    $objBodegaCelda->columna = $j;
                                    $objBodegaCelda->estado = 1;
                                    $objBodegaCelda->eliminado = 0;
                                    $objBodegaCelda->save();
                                }
                                $contador++;
                            }
                        }else{
                            $objBodegaFila = new BodegaFila();
                            $objBodegaFila->idBodega = $objBodega->id;
                            $objBodegaFila->fila = $i;
                            $objBodegaFila->estado = 1;
                            $objBodegaFila->eliminado = 0;
                            $objBodegaFila->save();
                            $idBodegaFila = $objBodegaFila->id;
                            for($j=1;$j<=$columnas;$j++){
                                $objBodegaCelda = new BodegaCelda();
                                $objBodegaCelda->idBodega = $id;
                                $objBodegaCelda->idBodegaFila = $idBodegaFila;
                                $objBodegaCelda->idModuloInicial = null;
                                $objBodegaCelda->idBodegaElemento = null;
                                $objBodegaCelda->contador = $contador;
                                $objBodegaCelda->fila = $i;
                                $objBodegaCelda->columna = $j;
                                $objBodegaCelda->estado = 1;
                                $objBodegaCelda->eliminado = 0;
                                $objBodegaCelda->save();
                                $contador++;
                            }
                        }
                    }

                    $mensaje = "Bodega modificada exitosamente";
                    $validar = true;
                }
                $listaBodega = Bodega::where('id','=',$id)
                ->where('eliminado','=',0)
                ->first();
                $arrayRetorno = [
                    'objBodega'=>$listaBodega,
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
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($id,$mensaje,$validar) {
                $listaBodega = Bodega::where('id','=',$id)
                ->where('eliminado','=',0)
                ->first();
                if($listaBodega == null){
                    $mensaje = "La bodega seleccionada ya ha sido eliminada, por favor recarga la página";
                }else{
                    $listaBodega->eliminado = 1;
                    $listaBodega->save();
                    $mensaje = "Bodega eliminada exitosamente";
                    $validar = true;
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
}
