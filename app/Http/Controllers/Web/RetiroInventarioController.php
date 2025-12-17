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
use App\Models\AlmacenamientoCliente;
use App\Models\Inventario;
use App\Models\Existencia;
use App\Models\TipoMovimiento;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class RetiroInventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $listaClientes = AlmacenamientoCliente::where('eliminado','=',0)
        ->where('estado','=',1)
        ->orderBy('razonSocial')
        ->get();

        $listaBodegas = Bodega::where('produccion','=',1)
        ->where('eliminado','=',0)
        ->where('estado','=',1)
        ->get();
        
       $arrayRetorno = [
            'listaClientes'=>$listaClientes,
            'listaBodegas'=>$listaBodegas,
        ];
        return view('web.inventario.retiroinventario')->with('arrayRetorno',$arrayRetorno);
    }

    public function cargarretiroinventario(Request $request)
    {
         $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
             $idBodega = $request->idBodega;
             $idCliente = $request->idCliente;

             $listaProductos = Inventario::join('existencias','inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('existencias.estado','=',1)
            ->where('existencias.eliminado','=',0)
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('inventarios.idCliente','=',$idCliente)
            ->select('inventarios.idConfiguracionBodega','inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->groupBy('inventarios.idConfiguracionBodega','inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->get();

            $listaUbicaciones = Inventario::join('existencias','inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('existencias.estado','=',1)
            ->where('existencias.eliminado','=',0)
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('inventarios.idCliente','=',$idCliente)
            ->select('inventarios.idConfiguracionBodega','configuracion_bodegas.codigo')
            ->groupBy('inventarios.idConfiguracionBodega','configuracion_bodegas.codigo')
            ->get();


            $listaInventario = Inventario::join('existencias','inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->select('existencias.*','inventarios.idConfiguracionBodega','configuracion_bodegas.codigo','inventarios.referenciaProducto','inventarios.descripcionProducto','tipo_movimientos.descripcionTipoMovimiento',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),'existencias.codigoImportacion','existencias.comentario')
/*              ->select('inventarios.idConfiguracionBodega','configuracion_bodegas.codigo','inventarios.id','inventarios.referenciaProducto','inventarios.descripcionProducto','tipo_movimientos.descripcionTipoMovimiento','existencias.fechaMovimiento','existencias.cajas','existencias.unidades','existencias.totalUnidades',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'))*/
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('inventarios.idCliente','=',$idCliente)
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('tipo_movimientos.identificadorTipoMovimiento','=',1)
            ->orderBy('existencias.fechaMovimiento')
            ->orderBy('inventarios.referenciaProducto')
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaUbicaciones'=>$listaUbicaciones,
                'listaProductos'=>$listaProductos,
                'listaInventario'=>$listaInventario,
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
                $idUsuario = session('idUsuario');
                $idBodega = $request->idBodega;
                $idCliente = $request->idCliente;
                $arrayProductosRetirar = $request->arrayProductosRetirar;
                $fechaActual = date('Y-m-d H:i:s');

                $listaTipoMovimiento = TipoMovimiento::where('identificadorTipoMovimiento','=',2)
                ->where('estado','=',1)
                ->where('eliminado','=',0)
                ->first();

                $idTipoMovimiento = $listaTipoMovimiento->id;

                 Existencia::whereIn('id',$arrayProductosRetirar)
                ->where('estado','=',1)
                ->where('eliminado','=',0)
                ->where('fechaRetiro','=',null)
                ->where('idTipoMovimiento','!=',$idTipoMovimiento)
                ->update(['fechaRetiro' => $fechaActual,'idTipoMovimiento' => $idTipoMovimiento,'idUsuarioRetiro'=>$idUsuario]);

                foreach($arrayProductosRetirar as $key=>$value) {

                    $listaExistencias = Existencia::join('inventarios','existencias.idInventario','inventarios.id')
                    ->select('existencias.*','inventarios.referenciaProducto','inventarios.idConfiguracionBodega')
                    ->where('existencias.id','=',$value)
                    ->where('existencias.estado','=',1)
                    ->where('existencias.eliminado','=',0)
                    ->first();
                    if($listaExistencias != null){
                        $idInventario = $listaExistencias->idInventario;
                        $referenciaProducto = $listaExistencias->referenciaProducto;
                        $idConfiguracionBodega = $listaExistencias->idConfiguracionBodega;
                         $listaInventario = Inventario::join('existencias','existencias.idInventario','inventarios.id')
                        ->where('inventarios.idCliente','=',$idCliente)
                        ->where('inventarios.referenciaProducto','=',$referenciaProducto)
                        ->where('inventarios.idConfiguracionBodega','=',$idConfiguracionBodega)
                        ->where('existencias.idTipoMovimiento','!=',$idTipoMovimiento)
                        ->where('existencias.estado','=',1)
                        ->where('existencias.eliminado','=',0)
                        ->where('inventarios.estado','=',1)
                        ->where('inventarios.eliminado','=',0)
                        ->get();
                        if($listaInventario->count() == 0){
                            Inventario::where('id','=',$idInventario)->update(['estado' => 0]);
                        }
                    }
                }
               
                $mensaje = "Retiro realizado exitosamente";
                $validar = true;
                $arrayRetorno = [
                    'listaInventario'=>$listaInventario,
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
