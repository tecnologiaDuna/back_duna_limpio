<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasEdwardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\response
     */

    public function consultaFacturaDevoluciones(Request $request)
    {
        $fechaInicial = '2021-01-01';
        $fechaFinal = '2022-12-31';
        $numeroDoc = $request->numero_doc;


        $dateInicial = date("Ymd", strtotime($fechaInicial));
        $dateFinal = date("Ymd", strtotime($fechaFinal));


        //FALTAN TIPO_DCTO, ZONA Y BUSCAR POR ARTICULO
        $devoluciones = DB::connection('oracle')
            ->select("SELECT VII_VENTAS.ARTICULO, VII_VENTAS.DESCRIPCION, VII_VENTAS.TIPO_DCTO, VII_VENTAS.NRO_DCTO, VII_VENTAS.FECHA, VII_VENTAS.PRECIO_1, VII_VENTAS.PRECIO_2, VII_VENTAS.CANTIDAD, VII_VENTAS.VR_UNTI, VII_VENTAS.NIT_CLIENTE, VII_VENTAS.NOM_CLIENTE, VII_VENTAS.FORMA_PAGO, VII_VENTAS.NOM_VENDEDOR, TIMOVIMIENTOENCAB.MV_ZONA
            FROM DUNA.VII_VENTAS VII_VENTAS, DUNA.TIMOVIMIENTOENCAB TIMOVIMIENTOENCAB         
            WHERE NIT_CLIENTE = '$numeroDoc'
            AND FECHA BETWEEN '$dateInicial' AND '$dateFinal'
            AND VII_VENTAS.TIPO_DCTO=timovimientoencab.mv_tipo
            AND VII_VENTAS.NRO_DCTO=timovimientoencab.mv_num
            ORDER BY VII_VENTAS.NRO_DCTO, VII_VENTAS.ARTICULO");

        //return response()->json($devoluciones);
        return view('general.consultaFacturaDevoluciones', compact('devoluciones'));
    }

    public function indexConsultaDevoluciones()
    {


        return view('general.indexConsultaDevoluciones');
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
