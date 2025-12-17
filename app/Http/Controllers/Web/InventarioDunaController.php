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
use App\Models\PrecioCliente;
use App\Models\PrecioInventario;
use App\Models\CabeceraInventario;
use Illuminate\Support\Facades\DB;
use PDF;
class InventarioDunaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      
        $listaClientes = AlmacenamientoCliente::where('identificadorCliente','=',1)
        ->where('eliminado','=',0)
        ->where('estado','=',1)
        ->first();

        $listaBodegas = Bodega::where('produccion','=',1)
        ->where('eliminado','=',0)
        ->where('estado','=',1)
        ->get();
        
       $arrayRetorno = [
            'listaClientes'=>$listaClientes,
            'listaBodegas'=>$listaBodegas,
        ];


        return view('web.inventario.inventarioduna')->with('arrayRetorno',$arrayRetorno);
    }

    public function sincronizarproductos()
    {
         $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
           
            $listaProductos = DB::connection('oracle')
            ->table('TIARTICULOS')
            ->select('MI_ARTIC','MI_DESC')
            ->get();
            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaProductos'=>$listaProductos,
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
                $objProductos = $request->objProductos;
                $idCliente = $objProductos[0]['idCliente'];
                $idConfiguracionBodega = $objProductos[0]['idConfiguracionBodega'];
                $listaCabeceraInventario = CabeceraInventario::where('estado','=',1)
                ->where('eliminado','=',0)
                ->where('idConfiguracionBodega','=',$idConfiguracionBodega)
                ->first();
                $listaTipoMovimiento = TipoMovimiento::where('identificadorTipoMovimiento','=',1)
                ->first();
                
                $idTipoMovimiento = $listaTipoMovimiento->id;
                $fechaActual = date('Y-m-d H:i:s');
                $validarNivelDisponible = true;
                $idCabeceraInventario = null;
                if($listaCabeceraInventario == null){
                   
                    $objCabeceraInventario = new CabeceraInventario();
                    $objCabeceraInventario->idCliente = $idCliente;
                    $objCabeceraInventario->idConfiguracionBodega = $idConfiguracionBodega;
                    $objCabeceraInventario->idUsuario = $idUsuario;
                    $objCabeceraInventario->fechaInicioInventario = $fechaActual;
                    $objCabeceraInventario->fechaFinInventario = null;
                    $objCabeceraInventario->comentario = "";
                    $objCabeceraInventario->estado = 1;
                    $objCabeceraInventario->eliminado = 0;
                    $objCabeceraInventario->save(); 
                    $idCabeceraInventario = $objCabeceraInventario->id;

                    $listaConfiguracionBodega = ConfiguracionBodega::where('id','=',$idConfiguracionBodega)
                    ->where('estado','=',1)
                    ->where('eliminado','=',0)
                    ->first();
                    $idNivel = $listaConfiguracionBodega->idNivel;

                    $listaPrecioCliente = PrecioCliente::where('idCliente','=',$idCliente)
                    ->where('idNivel','=',$idNivel)
                    ->where('estado','=',1)
                    ->where('eliminado','=',0)
                    ->first();

                    $objPrecioInventario = new PrecioInventario();
                    $objPrecioInventario->idCabeceraInventario = $idCabeceraInventario;
                    $objPrecioInventario->idPrecioCliente = $listaPrecioCliente->id;
                    $objPrecioInventario->fechaInicio = $fechaActual;
                    $objPrecioInventario->fechaFin = null;
                    $objPrecioInventario->comentario = "";
                    $objPrecioInventario->estado = 1;
                    $objPrecioInventario->eliminado = 0;
                    $objPrecioInventario->save();

                    
                }else{
                    if($listaCabeceraInventario->idCliente != $idCliente){
                        $validarNivelDisponible = false;
                    }else{
                        $idCabeceraInventario = $listaCabeceraInventario->id;

                    }
                }
                if($validarNivelDisponible == false){
                    $mensaje = "Ops!! Al parecer este nivel ha sido ocupado por otro cliente, intenta con un nivel diferente";
                }else{

                    foreach($objProductos as $key=>$value){
                        $idCliente = $value['idCliente'];
                        $idConfiguracionBodega = $value['idConfiguracionBodega'];
                        $referenciaProducto = $value['mi_artic'];
                        $descripcionProducto = $value['mi_desc'];
                        $codigoImportacion = $value['codigoImportacion'];
                        $comentario = $value['comentario'];

  

                        $listaInventario = Inventario::where('idCabeceraInventario','=',$idCabeceraInventario)
                        ->where('idConfiguracionBodega','=',$idConfiguracionBodega)
                        ->where('idCliente','=',$idCliente)
                        ->where('referenciaProducto','=',$referenciaProducto)
                        ->where('estado','=',1)
                        ->where('eliminado','=',0)
                        ->first();
                        $idInventario = 0;
                        if($listaInventario == null){
                            $objInventario = new Inventario();
                            $objInventario->idCabeceraInventario = $idCabeceraInventario;
                            $objInventario->idCliente = $idCliente;
                            $objInventario->idConfiguracionBodega = $idConfiguracionBodega;
                            $objInventario->referenciaProducto = $referenciaProducto;
                            $objInventario->descripcionProducto = $descripcionProducto;
                            $objInventario->idUsuario = $idUsuario;
                            $objInventario->comentario = "";
                            $objInventario->estado = 1;
                            $objInventario->eliminado = 0;
                            $objInventario->save();
                            $idInventario = $objInventario->id;
                        }else{
                            $idInventario = $listaInventario->id;
                        }
                        $cajas = $value['cajas'];
                        for($k=0;$k<$cajas;$k++){
                            $cantidad = $value['cantidad'];
                            $objExistencias = new Existencia();
                            $objExistencias->idTipoMovimiento = $idTipoMovimiento;
                            $objExistencias->idInventario = $idInventario;
                            $objExistencias->cajas = 1;
                            $objExistencias->unidades = $cantidad;
                            $objExistencias->totalUnidades = $cantidad;
                            $objExistencias->fechaMovimiento = $fechaActual;
                            $objExistencias->fechaRetiro = null;
                            $objExistencias->idUsuario = $idUsuario;
                            $objExistencias->idUsuarioRetiro = null;
                            $objExistencias->codigoImportacion = $codigoImportacion;
                            $objExistencias->comentario = $comentario;
                            $objExistencias->estado = 1;
                            $objExistencias->eliminado = 0;
                            $objExistencias->save();
                        }
                    }
                    $mensaje = "Productos guardados exitosamente";
                    $validar = true;
                }




                
                $arrayRetorno = [
                    'objProductos'=>$objProductos,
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
        /*$mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($request,$mensaje,$validar) {
                $idUsuario = session('idUsuario');
                $objProductos = $request->objProductos;
                $idCliente = $objProductos[0]['idCliente'];
                $idConfiguracionBodega = $objProductos[0]['idConfiguracionBodega'];

                $listaCliente = AlmacenamientoCliente::where('id','=',$idCliente)
                ->where('estado','=',1)
                ->where('eliminado','=',0)
                ->first();

                $identificadorCliente = $listaCliente->identificadorCliente;


                $listaInventario = Inventario::where('idConfiguracionBodega','=',$idConfiguracionBodega)
                ->where('estado','=',1)
                ->where('eliminado','=',0)
                ->first();
                $listaTipoMovimiento = TipoMovimiento::where('identificadorTipoMovimiento','=',1)
                ->first();
                $idTipoMovimiento = $listaTipoMovimiento->id;
                $fechaActual = date('Y-m-d H:i:s');
                if($listaInventario != null){
                    if($listaInventario->idCliente != $idCliente){
                        $mensaje = "Ops!! Al parecer este nivel ha sido ocupado por otro cliente, intenta con un nivel diferente";
                    }else{
                 
                        foreach($objProductos as $key=>$value){
                            $idCliente = $value['idCliente'];
                            $idConfiguracionBodega = $value['idConfiguracionBodega'];
                            $referenciaProducto = $value['mi_artic'];
                            $descripcionProducto = $value['mi_desc'];
                            $codigoImportacion = $value['codigoImportacion'];
                            $comentario = $value['comentario'];

      

                            $listaInventario = Inventario::where('idConfiguracionBodega','=',$idConfiguracionBodega)
                            ->where('idCliente','=',$idCliente)
                            ->where('referenciaProducto','=',$referenciaProducto)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();
                            $idInventario = 0;
                            if($listaInventario == null){
                                $idCabeceraInventario = null;
                                if($identificadorCliente != 1){
                                    $objCabeceraInventario = new CabeceraInventario();
                                    $objCabeceraInventario->idCliente = $idCliente;
                                    $objCabeceraInventario->idConfiguracionBodega = $idConfiguracionBodega;
                                    $objCabeceraInventario->idUsuario = $idUsuario;
                                    $objCabeceraInventario->comentario = "";
                                    $objCabeceraInventario->estado = 1;
                                    $objCabeceraInventario->eliminado = 0;
                                    $objCabeceraInventario->save(); 
                                    $idCabeceraInventario = $objCabeceraInventario->id;
                                }
                                $objInventario = new Inventario();
                                $objInventario->idCabeceraInventario = $idCabeceraInventario;
                                $objInventario->idCliente = $idCliente;
                                $objInventario->idConfiguracionBodega = $idConfiguracionBodega;
                                $objInventario->referenciaProducto = $referenciaProducto;
                                $objInventario->descripcionProducto = $descripcionProducto;
                                $objInventario->idUsuario = $idUsuario;
                                $objInventario->comentario = "";
                                $objInventario->estado = 1;
                                $objInventario->eliminado = 0;
                                $objInventario->save();
                                $idInventario = $objInventario->id;
                            }else{
                                $idInventario = $listaInventario->id;
                            }

                            if($identificadorCliente != 1){

                                $listaConfiguracionBodega = ConfiguracionBodega::where('id','=',$idConfiguracionBodega)
                                ->where('estado','=',1)
                                ->where('eliminado','=',0)
                                ->first();

                                $idNivel = $listaConfiguracionBodega->idNivel;

                                $listaPrecioCliente = PrecioCliente::where('idCliente','=',$idCliente)
                                ->where('idNivel','=',$idNivel)
                                ->where('estado','=',1)
                                ->where('eliminado','=',0)
                                ->first();

                                $objPrecioInventario = new PrecioInventario();
                                $objPrecioInventario->idInventario = $idInventario;
                                $objPrecioInventario->idPrecioCliente = $listaPrecioCliente->id;
                                $objPrecioInventario->fechaInicio = $fechaActual;
                                $objPrecioInventario->fechaFin = null;
                                $objPrecioInventario->comentario = "";
                                $objPrecioInventario->estado = 1;
                                $objPrecioInventario->eliminado = 0;
                                $objPrecioInventario->save();
                            }
                            

                            $cajas = $value['cajas'];
                            for($k=0;$k<$cajas;$k++){
                                $cantidad = $value['cantidad'];
                               // $totalUnidades = $value['totalUnidades'];
                                $objExistencias = new Existencia();
                                $objExistencias->idTipoMovimiento = $idTipoMovimiento;
                                $objExistencias->idInventario = $idInventario;
                                $objExistencias->cajas = 1;
                                $objExistencias->unidades = $cantidad;
                                $objExistencias->totalUnidades = $cantidad;
                                $objExistencias->fechaMovimiento = $fechaActual;
                                $objExistencias->fechaRetiro = null;
                                $objExistencias->idUsuario = $idUsuario;
                                $objExistencias->idUsuarioRetiro = null;
                                $objExistencias->codigoImportacion = $codigoImportacion;
                                $objExistencias->comentario = $comentario;
                                $objExistencias->estado = 1;
                                $objExistencias->eliminado = 0;
                                $objExistencias->save();
                            }
                            

                        }
                    }
                }else{
                    foreach($objProductos as $key=>$value){
                        $idCliente = $value['idCliente'];
                        $idConfiguracionBodega = $value['idConfiguracionBodega'];
                        $referenciaProducto = $value['mi_artic'];
                        $descripcionProducto = $value['mi_desc'];
                        $codigoImportacion = $value['codigoImportacion'];
                        $comentario = $value['comentario'];
                        $idCabeceraInventario = null;
                        if($identificadorCliente != 1){
                            $objCabeceraInventario = new CabeceraInventario();

                            $objCabeceraInventario->idCliente = $idCliente;
                            $objCabeceraInventario->idConfiguracionBodega = $idConfiguracionBodega;
                            $objCabeceraInventario->idUsuario = $idUsuario;
                            $objCabeceraInventario->comentario = "";
                            $objCabeceraInventario->estado = 1;
                            $objCabeceraInventario->eliminado = 0;
                            $objCabeceraInventario->save(); 
                            $idCabeceraInventario = $objCabeceraInventario->id;
                        }

                        $objInventario = new Inventario();
                        $objInventario->idCabeceraInventario = $idCabeceraInventario;
                        $objInventario->idCliente = $idCliente;
                        $objInventario->idConfiguracionBodega = $idConfiguracionBodega;
                        $objInventario->referenciaProducto = $referenciaProducto;
                        $objInventario->descripcionProducto = $descripcionProducto;
                        $objInventario->idUsuario = $idUsuario;
                        $objInventario->comentario = "";
                        $objInventario->estado = 1;
                        $objInventario->eliminado = 0;
                        $objInventario->save();

                        $idInventario = $objInventario->id;

                        

                        if($identificadorCliente != 1){

                            $listaConfiguracionBodega = ConfiguracionBodega::where('id','=',$idConfiguracionBodega)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();

                            $idNivel = $listaConfiguracionBodega->idNivel;

                            $listaPrecioCliente = PrecioCliente::where('idCliente','=',$idCliente)
                            ->where('idNivel','=',$idNivel)
                            ->where('estado','=',1)
                            ->where('eliminado','=',0)
                            ->first();

                            $objPrecioInventario = new PrecioInventario();
                            $objPrecioInventario->idInventario = $idInventario;
                            $objPrecioInventario->idPrecioCliente = $listaPrecioCliente->id;
                            $objPrecioInventario->fechaInicio = $fechaActual;
                            $objPrecioInventario->fechaFin = null;
                            $objPrecioInventario->comentario = "";
                            $objPrecioInventario->estado = 1;
                            $objPrecioInventario->eliminado = 0;
                            $objPrecioInventario->save();
                        }
      


                        $cajas = $value['cajas'];
                        for($k=0;$k<$cajas;$k++){
                            $cantidad = $value['cantidad'];
                            $objExistencias = new Existencia();
                            $objExistencias->idTipoMovimiento = $idTipoMovimiento;
                            $objExistencias->idInventario = $idInventario;
                            $objExistencias->cajas = 1;
                            $objExistencias->unidades = $cantidad;
                            $objExistencias->totalUnidades = $cantidad;
                            $objExistencias->fechaMovimiento = $fechaActual;
                            $objExistencias->fechaRetiro = null;
                            $objExistencias->idUsuario = $idUsuario;
                            $objExistencias->idUsuarioRetiro = null;
                            $objExistencias->codigoImportacion = $codigoImportacion;
                            $objExistencias->comentario = $comentario;
                            $objExistencias->estado = 1;
                            $objExistencias->eliminado = 0;
                            $objExistencias->save();
                        }
                    }
                }
                $mensaje = "Productos guardados exitosamente";
                $validar = true;
                $arrayRetorno = [
                    'objProductos'=>$objProductos,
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
        ]);*/
    }

    public function generarcomprobanteingresopdf($nombrePdf){
     /*   $mensaje = "Error interno de la aplicación";
        $validar = false;

        try {
            $arrayRetorno = [

            ];
            $pdf = PDF::loadView('pdf.comprobanteingreso',compact('arrayRetorno'));
            return $pdf->setPaper('A4')->download('comprobanteingreso'.$nombrePdf.'.pdf');   


        }catch (\Exception $e) {
            $mensaje = $e->getMessage();
        }
        return 0;*/

    }

    public function cargarinventarioduna(Request $request)
    {
         $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
             $idConfiguracionBodega = $request->idConfiguracionBodega;
             $idCliente = $request->idCliente;


/*
           
            $listaMovimientos = Existencia::join('inventarios', 'inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->select('inventarios.referenciaProducto','inventarios.descripcionProducto',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),DB::RAW('SUM(existencias.cajas) as cajas'),DB::RAW('SUM(existencias.totalUnidades) as totalUnidades'),'existencias.unidades',DB::RAW('1 AS identificadorTipoMovimiento'),DB::RAW('"INGRESO" as descripcionTipoMovimiento'))
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('inventarios.idCliente','=',$idCliente)
            ->where('inventarios.idConfiguracionBodega','=',$idConfiguracionBodega)
            ->groupBy('inventarios.referenciaProducto','inventarios.descripcionProducto','existencias.fechaMovimiento','existencias.cajas','existencias.totalUnidades','existencias.unidades')
            ->get();

           

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaMovimientos'=>$listaMovimientos,
                'mensaje'=>$mensaje,
                'validar'=>$validar
            ]);*/


             $listaInventario = Inventario::join('existencias','inventarios.id','existencias.idInventario')
            ->join('tipo_movimientos','existencias.idTipoMovimiento','tipo_movimientos.id')
            ->select('inventarios.idConfiguracionBodega','inventarios.id as idInventario','inventarios.referenciaProducto','inventarios.descripcionProducto',DB::RAW('DATE_FORMAT(existencias.fechaMovimiento, "%d/%m/%Y %H:%i:%s") AS fechaMovimiento'),DB::RAW('SUM(existencias.cajas) as cajas'),DB::RAW('SUM(existencias.unidades) as unidades'),'existencias.codigoImportacion','existencias.comentario')
            ->where('inventarios.idConfiguracionBodega','=',$idConfiguracionBodega)
            ->where('inventarios.idCliente','=',$idCliente)
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->where('tipo_movimientos.identificadorTipoMovimiento','=',1)
            ->orderBy('existencias.fechaMovimiento','desc')
            ->groupBy('inventarios.idConfiguracionBodega','existencias.cajas','existencias.unidades','inventarios.id','inventarios.referenciaProducto','inventarios.descripcionProducto','tipo_movimientos.identificadorTipoMovimiento','existencias.fechaMovimiento','existencias.codigoImportacion','existencias.comentario')
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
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

     public function cargarbodegainventarioduna(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
             $idBodega = $request->idBodega;
             $idCliente = $request->idCliente;
             $listaBodegaFila = BodegaFila::where('idBodega','=',$idBodega)
            ->where('eliminado','=',0)
            ->get();
            $listaBodegaCelda = BodegaCelda::where('bodega_celdas.idBodega','=',$idBodega)
            ->leftjoin('bodega_elementos','bodega_celdas.idBodegaElemento','bodega_elementos.id')
            ->select('bodega_celdas.*','bodega_elementos.descripcionElemento','bodega_elementos.colorFondo','bodega_elementos.colorLetra','bodega_elementos.identificadorElemento')
            ->where('bodega_celdas.eliminado','=',0)
            ->get();
             $listaModulos = ConfiguracionBodega::leftjoin('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->leftjoin('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->leftjoin('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->leftjoin('bodega_celdas','configuracion_bodegas.idBodegaCelda','bodega_celdas.id')
            ->leftjoin('bodega_elementos','bodega_celdas.idBodegaElemento','bodega_elementos.id')
            ->select('configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idModulo','modulos.descripcionModulo','modulos.letraModulo','configuracion_bodegas.idPasillo','pasillos.numeroPasillo','pasillos.descripcionPasillo','configuracion_bodegas.idBloque','bloques.letraBloque','bodega_elementos.colorLetra','bodega_elementos.colorFondo')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idModulo','modulos.descripcionModulo','modulos.letraModulo','configuracion_bodegas.idPasillo','pasillos.numeroPasillo','pasillos.descripcionPasillo','configuracion_bodegas.idBloque','bloques.letraBloque','bodega_elementos.colorLetra','bodega_elementos.colorFondo')
            ->get();
             $listaConfiguracionBodega = ConfiguracionBodega::join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->join('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->join('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->join('nivels','configuracion_bodegas.idNivel','nivels.id')
            ->select('configuracion_bodegas.id','configuracion_bodegas.idBodega','configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo','configuracion_bodegas.idNivel','configuracion_bodegas.ubicacionMatriz','configuracion_bodegas.codigo','configuracion_bodegas.estado','configuracion_bodegas.eliminado','pasillos.descripcionPasillo','pasillos.numeroPasillo','bloques.descripcionBloque','bloques.letraBloque','modulos.descripcionModulo','modulos.letraModulo','nivels.descripcionNivel','nivels.numeroNivel')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('configuracion_bodegas.id','configuracion_bodegas.idBodega','configuracion_bodegas.idBodegaCelda','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque','configuracion_bodegas.idModulo','configuracion_bodegas.idNivel','configuracion_bodegas.ubicacionMatriz','configuracion_bodegas.codigo','configuracion_bodegas.estado','configuracion_bodegas.eliminado','pasillos.descripcionPasillo','pasillos.numeroPasillo','bloques.descripcionBloque','bloques.letraBloque','modulos.descripcionModulo','modulos.letraModulo','nivels.descripcionNivel','nivels.numeroNivel')
            ->orderBy('nivels.numeroNivel','desc')
            ->get();


            /*$listaInventario = Inventario::join('configuracion_bodegas','inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->where('inventarios.estado','=',1)
            ->where('inventarios.eliminado','=',0)
            ->get();*/
            $listaCabeceraInventario = CabeceraInventario::join('configuracion_bodegas','cabecera_inventarios.idConfiguracionBodega','configuracion_bodegas.id')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->where('cabecera_inventarios.estado','=',1)
            ->where('cabecera_inventarios.eliminado','=',0)
            ->get();

            $listaPrecioCliente = PrecioCliente::where('idCliente','=',$idCliente)
            ->where('estado','=',1)
            ->where('eliminado','=',0)
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaPrecioCliente'=>$listaPrecioCliente,
                'listaBodegaFila'=>$listaBodegaFila,
                'listaBodegaCelda'=>$listaBodegaCelda,
                'listaModulos'=>$listaModulos,
                'listaConfiguracionBodega'=>$listaConfiguracionBodega,
                'listaInventario'=>$listaCabeceraInventario,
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
            $idConfiguracionBodega = $id;

             /*$listaPasillos = ConfiguracionBodega::join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->select('pasillos.id','pasillos.descripcionPasillo','pasillos.numeroPasillo')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('pasillos.id','pasillos.descripcionPasillo','pasillos.numeroPasillo')
            ->get();

            $listaBloques = ConfiguracionBodega::join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->join('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->select('bloques.id','bloques.descripcionBloque','bloques.letraBloque','configuracion_bodegas.idPasillo')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('bloques.id','bloques.descripcionBloque','bloques.letraBloque','configuracion_bodegas.idPasillo')
            ->get();

            $listaModulos = ConfiguracionBodega::join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->join('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->join('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->select('modulos.id','modulos.descripcionModulo','modulos.letraModulo','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->groupBy('modulos.id','modulos.descripcionModulo','modulos.letraModulo','configuracion_bodegas.idPasillo','configuracion_bodegas.idBloque')
            ->get();

            $listaConfiguracionBodega = ConfiguracionBodega::join('pasillos','configuracion_bodegas.idPasillo','pasillos.id')
            ->join('bloques','configuracion_bodegas.idBloque','bloques.id')
            ->join('modulos','configuracion_bodegas.idModulo','modulos.id')
            ->join('nivels','configuracion_bodegas.idNivel','nivels.id')
            ->select('configuracion_bodegas.*','pasillos.descripcionPasillo','pasillos.numeroPasillo','bloques.descripcionBloque','bloques.letraBloque','modulos.descripcionModulo','modulos.letraModulo','nivels.descripcionNivel','nivels.numeroNivel')
            ->where('configuracion_bodegas.idBodega','=',$idBodega)
            ->where('configuracion_bodegas.estado','=',1)
            ->where('configuracion_bodegas.eliminado','=',0)
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaPasillos'=>$listaPasillos,
                'listaBloques'=>$listaBloques,
                'listaModulos'=>$listaModulos,
                'listaConfiguracionBodega'=>$listaConfiguracionBodega,
                'mensaje'=>$mensaje,
                'validar'=>$validar
            ]);*/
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
