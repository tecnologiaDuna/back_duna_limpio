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

class InventarioTerceroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $listaClientes = AlmacenamientoCliente::where('identificadorCliente','=',2)
        ->where('eliminado','=',0)
        ->where('estado','=',1)
        ->get();

        $listaBodegas = Bodega::where('produccion','=',1)
        ->where('eliminado','=',0)
        ->where('estado','=',1)
        ->get();
        
       $arrayRetorno = [
            'listaClientes'=>$listaClientes,
            'listaBodegas'=>$listaBodegas,
        ];
        return view('web.inventario.inventariotercero')->with('arrayRetorno',$arrayRetorno);
    }

    public function sincronizarproductostercero()
    {
         $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
           
            $listaProductos = Producto::where('estado','=',1)
            ->where('eliminado','=',0)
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
