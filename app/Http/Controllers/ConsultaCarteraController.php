<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaCarteraController extends Controller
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

    public function verLista4(Request $request)
    {
        $fechaInicial = $request->input('fecha_inicial');
        $fechaFinal = $request->input('fecha_final');

        // Ajustar las fechas para incluir todo el día de la fecha final
        $fechaFinal = date("Ymd", strtotime($fechaFinal . ' +1 day'));

        // Realizar el formato de las fechas según lo necesites
        $dateInicial = date("Ymd", strtotime($fechaInicial));
        $dateFinal = date("Ymd", strtotime($fechaFinal));

        $consultas = DB::connection('oracle')->select("SELECT CREATED_AT, IDPEDIDO, TIPODOC, IDCLIEN, CODVENDEDOR, LISTAPRECIOS, USUARIOCREA, CONDPAGO, DSCTO, OBSCARTE 
                                                      FROM CRM_PEDIDO_GEN 
                                                      WHERE CREATED_AT >= '$dateInicial' AND CREATED_AT < '$dateFinal' 
                                                      ORDER BY CREATED_AT DESC");

        return view('general.consultaCartera', compact('consultas'));
    }

    public function verDetallesPedido($idPedido)
    {
        // Consulta para obtener los detalles del pedido
        $detallesPedido = DB::connection('oracle')
            ->select("SELECT IDREF AS codigo_producto, CANT AS cantidad, DSCTO AS descuento, IMPTO AS impuesto, PRECIO AS precio, LISTA AS lista_precio
                      FROM CRM_PEDIDO_DET
                      WHERE IDPEDIDO = '$idPedido' ORDER BY IDREF ASC");

        // Renderiza la vista de detalles del pedido y pasa los datos
        return view('general.detallePedido')->with('detallesPedido', $detallesPedido)->with('idPedido', $idPedido);
    }


    public function indexConsultaCartera()
    {
        return view('general.indexConsultaCartera');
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
