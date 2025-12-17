<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasGeneralesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function consultaDevoluciones()
    {


        $devoluciones = DB::connection('oracle')
            ->select("SELECT VII_VENTAS.ARTICULO, VII_VENTAS.GRUPO, VII_VENTAS.DESCRIPCION, VII_VENTAS.TIPO_DCTO, VII_VENTAS.NRO_DCTO, VII_VENTAS.SECUENCIA, VII_VENTAS.FECHA, VII_VENTAS.PRECIO_1, VII_VENTAS.PRECIO_2, VII_VENTAS.CANTIDAD, VII_VENTAS.BODEGA, VII_VENTAS.BODEGA2, VII_VENTAS.VR_UNTI, VII_VENTAS.VR_COSTO, VII_VENTAS.VENTA_BRUTA, VII_VENTAS.DCT1, VII_VENTAS.DCT2, VII_VENTAS.VR_VTA_NETA, VII_VENTAS.MV_VENDED, VII_VENTAS.NOM_VENDEDOR, VII_VENTAS.NIT_CLIENTE, VII_VENTAS.NOM_CLIENTE, VII_VENTAS.CIUDAD, VII_VENTAS.TELLEFONO, VII_VENTAS.FORMA_PAGO, VII_VENTAS.COD_DEVOL, VII_VENTAS.NOM_DEVOLUCION
            FROM DUNA.VII_VENTAS VII_VENTAS
            WHERE NIT_CLIENTE = '40078897'
            AND FECHA BETWEEN '20201201' AND '20221122'
            ORDER BY VII_VENTAS.NRO_DCTO, VII_VENTAS.ARTICULO");
        /*
        $productos = DB::connection('oracle')->table('TIARTICULOS')
        ->select('mi_artic','mi_desc')
        ->orderBy('mi_artic','asc')
        ->get();
 */
        //    return response()->json($devoluciones);

        return view('general.consultaDevoluciones', compact('devoluciones'));
    }

    public function index()
    {
        //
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
