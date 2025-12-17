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

class ExistenciasController extends Controller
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
       $arrayRetorno = [
            'listaClientes'=>$listaClientes,
        ];
        return view('web.inventario.existencias')->with('arrayRetorno',$arrayRetorno);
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
        //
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
             $idCliente = $id;
           
            $listaProductos = Inventario::join('existencias', 'inventarios.id','existencias.idInventario')
            ->where('inventarios.eliminado','=',0)
            ->where('inventarios.estado','=',1)
            ->where('existencias.eliminado','=',0)
            ->where('existencias.estado','=',1)
            ->where('inventarios.idCliente','=',$idCliente)
            ->select('inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->groupBy('inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->orderBy('existencias.updated_at','desc')
            ->get();


             $listaExistencias = Existencia::join('inventarios', 'inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->join('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->join('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->join('nivels','configuracion_bodegas.idNivel','nivels.id')
            ->join('usuarios','existencias.idUsuario','usuarios.id')
            ->select('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto','existencias.codigoImportacion','existencias.comentario',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),DB::RAW('SUM(existencias.cajas) as cajas'),DB::RAW('SUM(existencias.totalUnidades) as totalUnidades'),'existencias.totalUnidades as unidadesCaja')
            ->where('tipo_movimientos.identificadorTipoMovimiento','=',1)
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('existencias.estado','=',1)
            ->where('existencias.eliminado','=',0)
            ->where('inventarios.idCliente','=',$idCliente)
            ->groupBy('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto','existencias.codigoImportacion','existencias.comentario','existencias.fechaMovimiento','existencias.cajas','existencias.totalUnidades')
            ->orderBy('existencias.updated_at','asc')
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaProductos'=>$listaProductos,
                'listaExistencias'=>$listaExistencias,
                'mensaje'=>$mensaje,
                'validar'=>$validar
            ]);


          /*  $listaProductos = Inventario::join('existencias', 'inventarios.id','existencias.idInventario')
            ->where('inventarios.eliminado','=',0)
            ->where('inventarios.idCliente','=',$idCliente)
            ->select('inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->groupBy('inventarios.referenciaProducto','inventarios.descripcionProducto')
            ->orderBy('existencias.updated_at','desc')
            ->get();


           
            $listaMovimientosIngreso = Existencia::join('inventarios', 'inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->join('usuarios','existencias.idUsuario','usuarios.id')
            ->select('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),DB::RAW('SUM(existencias.cajas) as cajas'),DB::RAW('SUM(existencias.totalUnidades) as totalUnidades'),'existencias.unidades',DB::RAW('1 AS identificadorTipoMovimiento'),DB::RAW('"INGRESO" as descripcionTipoMovimiento'),'existencias.codigoImportacion','existencias.comentario')
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('inventarios.idCliente','=',$idCliente)
            ->groupBy('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto','existencias.fechaMovimiento','existencias.cajas','existencias.totalUnidades','existencias.unidades','existencias.codigoImportacion','existencias.comentario')
            ->get();

            $listaMovimientosRetiro = Existencia::join('inventarios', 'inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->join('usuarios','existencias.idUsuarioRetiro','usuarios.id')
            ->select('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto',DB::RAW('SUM(existencias.cajas) as cajas'),DB::RAW('SUM(existencias.totalUnidades) as totalUnidades'),'existencias.unidades',DB::RAW('DATE_FORMAT(existencias.fechaRetiro, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),'tipo_movimientos.identificadorTipoMovimiento','tipo_movimientos.descripcionTipoMovimiento','existencias.codigoImportacion','existencias.comentario')
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('inventarios.idCliente','=',$idCliente)
            ->where('tipo_movimientos.identificadorTipoMovimiento','=',2)
            ->groupBy('usuarios.nombres','configuracion_bodegas.codigo','inventarios.referenciaProducto','existencias.cajas','existencias.totalUnidades','existencias.unidades','existencias.fechaRetiro','tipo_movimientos.identificadorTipoMovimiento','tipo_movimientos.descripcionTipoMovimiento','existencias.codigoImportacion','existencias.comentario')
            ->get();

            $listaMovimientos  = $listaMovimientosIngreso->concat($listaMovimientosRetiro);

           */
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
