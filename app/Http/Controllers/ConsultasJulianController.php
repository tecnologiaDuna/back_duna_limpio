<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasJulianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function movimientoInventario(Request $request)
    {
        $fechaInicial = $request->input('fecha_inicial');
        $fechaFinal = $request->input('fecha_final');

        // Realizar el formato de las fechas según lo necesites
        $dateInicial = date("Ymd", strtotime($fechaInicial));
        $dateFinal = date("Ymd", strtotime($fechaFinal));

        $devoluciones = DB::connection('oracle')
            ->select("SELECT ARTICULO, DESCRIPCION, TIPO_DCTO, NRO_DCTO, FECHA, CANTIDAD, BODEGA from VII_VENTAS_TODOS WHERE TIPO_DCTO IN ('DES', 'DEE') AND FECHA BETWEEN '$dateInicial' AND '$dateFinal' ORDER BY FECHA ASC");

        return view('general.consultaJulian', compact('devoluciones'));
    }


    public function indexMovimientoInventario()
    {
        return view('general.indexConsultaJulian');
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
