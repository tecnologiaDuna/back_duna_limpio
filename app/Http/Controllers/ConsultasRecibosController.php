<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ConsultasRecibosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\response
     */

    public function consultaRecibos(Request $request)
    {
        $fechaInicial = $request->fecha_inicial;
        $fechaFinal = $request->fecha_final;
        $numeroDoc = $request->numero_doc;


        $dateInicial = date("Ymd", strtotime($fechaInicial));
        $dateFinal = date("Ymd", strtotime($fechaFinal));
        

        $recibosComercial = DB::connection('oracle')
        ->select("SELECT 'VENDE RECIBO' as vende_recibo, 'Fecha' FROM  VIK_X01_RECIBOS_NOTAS WHERE 'Fecha' BETWEEN '$dateInicial' AND '$dateFinal'
            ");

        //return response()->json($devoluciones);
        return view('general.consultaRecibos', compact('recibosComercial'));
    }

        public function indexRecibos()
    {
        

        return view('general.indexRecibos');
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
