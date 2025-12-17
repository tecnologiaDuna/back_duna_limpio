<?php

namespace App\Http\Controllers;

use App\Models\Pasillo;
use App\Models\Bloque;
use App\Models\Ubicacion;
use App\Models\Nivel;
use App\Models\Bodega;
use App\Models\Inventario;
use App\Models\Existencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inventario.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agregarProductoNuevo(Request $request)
    {

        $hoy = date("Ymd");

        $producto = $request->producto;
        $descProducto = 'Descripcion';
        $bodega = $request->bodega;
        $pasillo = $request->pasillo;
        $bloque = $request->bloque;
        $modulo = $request->modulo;
        $nivel = $request->nivel;
        $cajas = $request->cajas;
        $unidades = $request->unidades;
        $totalUnidades = $cajas*$unidades;
        $codUbicacion = $pasillo.$bloque.$modulo.$nivel;
        $fechaIngreso = $hoy;
        $fechaUltimoMov = $hoy;
        $cliente = 'duna';
        $estado = '1';
        $cajas = $request->cajas;
        $usuario = 'rdalzate';



        $objInventario = new Inventario();

            $objInventario->idProducto = $producto;
            $objInventario->descProducto = $descProducto;
            $objInventario->bodega = $bodega;
            $objInventario->pasillo = $pasillo;
            $objInventario->bloque = $bloque;
            $objInventario->modulo = $modulo;
            $objInventario->nivel = $nivel;
            $objInventario->cajas = $cajas;
            $objInventario->unidades = $unidades;
            $objInventario->totalUnidades = $totalUnidades;
            $objInventario->codUbicacion = $codUbicacion;
            $objInventario->fechaIngreso = $fechaIngreso;
            $objInventario->fechaUltimoMov = $fechaUltimoMov;
            $objInventario->cliente = $cliente;
            $objInventario->estado = $estado;
            $objInventario->usuario = $usuario;

        $objInventario->save();

        $infoInventario = Existencia::where('idProducto','=',$producto)->get();

        foreach($infoInventario as $info){
            $cantidadActual = $info->existencia;
        }

        $cantidadUpdate = $cantidadActual+$totalUnidades;

        $existencia = Existencia::where('idProducto', '=', $producto)->first();

        $existencia->existencia = $cantidadUpdate;

        $existencia->save();

       /* Existencia::where('idProducto','=',$producto)
                    ->update['existencia' => $cantidadUpdate]);*/

        return redirect('/detalleExistencias/'.$producto);

     return response()->json($cajas);
     //return view('inventario.index');
    }

    public function agregarProducto()
    {
        $pasillos = Pasillo::get();
        $bloques = Bloque::get();
        $modulos = Ubicacion::get();
        $niveles = Nivel::get();
        $bodegas = Bodega::get();

        $productos = DB::connection('oracle')->table('TIARTICULOS')
        ->select('mi_artic','mi_desc')
        ->orderBy('mi_artic','asc')
        ->get();

        return view('inventario.agregarProducto', compact('pasillos','bloques','modulos','niveles','bodegas','productos'));
    }

    public function listarExistencias()
    {
        $inventario = Inventario::selectRaw('idProducto, descProducto, SUM(cajas) as cajas, SUM(totalUnidades) as totalUnidades')
        ->groupBy('idProducto')
        ->groupBy('descProducto')
        ->get();

       // $inventario = Inventario::select('idProducto')->groupBy('idProducto')->sum('totalUnidades')->get();

       // $inventario = Inventario::get();

       //return response()->json($inventario);


        return view('inventario.listarExistencias', compact('inventario'));
    }

    public function irCrearExistencia()
    {
        $productos = DB::connection('oracle')->table('TIARTICULOS')
        ->select('mi_artic','mi_desc')
        ->orderBy('mi_artic','asc')
        ->get();

        return view('inventario.crearExistencia', compact('productos'));
    }

    public function crearExistencia(Request $request)
    {
        $array = DB::transaction(function() use($request) {

            $idProducto = $request->producto;
            $descProducto = '';
            $hoy = date("Y-m-d H:i:s");
            $usuario = 'usuario';
            $estado = '1';

            $producto = DB::connection('oracle')->table('TIARTICULOS')
            ->select('MI_DESC')
            ->where('MI_ARTIC','=',$idProducto)->get();

            foreach($producto as $prod){
                $descProducto = $prod->mi_desc;
            }

            $objExistencia = new Existencia();
                $objExistencia->idProducto = $idProducto;
                $objExistencia->descProducto = $descProducto;
                $objExistencia->existencia = 0;
                $objExistencia->fechaUdpate = $hoy;
                $objExistencia->estado = 1;
                $objExistencia->usuario = $usuario;
            $objExistencia->save();
        });

        return back();
    }

    public function listarExistencia()
    {
        $existencias = Existencia::get();

    return view('inventario.listarExistencia', compact('existencias'));

    }

    public function agregarExistencia(Request $request)
    {
        $pasillos = Pasillo::get();
        $bloques = Bloque::get();
        $modulos = Ubicacion::get();
        $niveles = Nivel::get();
        $bodegas = Bodega::get();
        $idProducto = $request->idProducto;

        // $productos = DB::connection('oracle')->table('TIARTICULOS')
        // ->select('mi_artic','mi_desc')
        // ->orderBy('mi_artic','asc')
        // ->get();

        return view('inventario.agregarProducto', compact('pasillos','bloques','modulos','niveles','bodegas','idProducto'));
    }

    public function detalleExistencias(Request $request)
    {
        $idProducto = $request->idProducto;

        $detalle = Inventario::where('idProducto','=',$idProducto)
        ->get();

       // $inventario = Inventario::select('idProducto')->groupBy('idProducto')->sum('totalUnidades')->get();

       // $inventario = Inventario::get();

       //return response()->json($inventario);


        return view('inventario.detalleExistencias', compact('detalle','idProducto'));
    }

}
