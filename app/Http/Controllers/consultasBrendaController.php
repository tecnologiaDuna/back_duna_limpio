<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class consultasBrendaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function consultaArticulos(Request $request)
    {
        $fechaInicial = $request->fecha_inicial;
        $fechaFinal = $request->fecha_final;
        $tipoDcto = $request->tipo_dcto;


        $dateInicial = date("Ymd", strtotime($fechaInicial));
        $dateFinal = date("Ymd", strtotime($fechaFinal));

        $inventarios = DB::connection('oracle')
            ->select("SELECT VII_VENTAS.ARTICULO, VII_VENTAS.GRUPO, VII_VENTAS.DESCRIPCION, VII_VENTAS.TIPO_DCTO, VII_VENTAS.NRO_DCTO, VII_VENTAS.FECHA, VII_VENTAS.PRECIO_1, VII_VENTAS.PRECIO_2, VII_VENTAS.CANTIDAD, VII_VENTAS.VR_UNTI, VII_VENTAS.NIT_CLIENTE, VII_VENTAS.NOM_CLIENTE, VII_VENTAS.FORMA_PAGO, VII_VENTAS.NOM_VENDEDOR, TIMOVIMIENTOENCAB.MV_ZONA
            FROM DUNA.VII_VENTAS VII_VENTAS, DUNA.TIMOVIMIENTOENCAB TIMOVIMIENTOENCAB         
            WHERE TIPO_DCTO = '$tipoDcto'
            AND FECHA BETWEEN '$dateInicial' AND '$dateFinal'
            AND VII_VENTAS.TIPO_DCTO=timovimientoencab.mv_tipo
            AND VII_VENTAS.NRO_DCTO=timovimientoencab.mv_num
            ORDER BY VII_VENTAS.NRO_DCTO, VII_VENTAS.ARTICULO");


        return view('general.consultaArticulos', compact('inventarios'));
    }


    public function indexConsultaInventarios()
    {
        return view('general.indexConsultaArticulos');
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
