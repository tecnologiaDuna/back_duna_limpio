<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasIvanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function indexConsultaClientePorFactura()
    {
        return view('ivan.indexConsultaFacturaCliente');
    }

    public function consultaClientePorFactura(Request $request)
    {
        try {
            $request->validate([
                'numero_doc' => 'required|integer',
            ], [
                'numero_doc.required' => 'El campo número de factura es obligatorio.',
                'numero_doc.integer' => 'El número de factura debe ser un valor numérico.',
            ]);

            $numeroFactura = $request->numero_doc;

            $resultado = DB::connection('oracle')->select("
                SELECT 
                    TF.FC_NUM AS numero_factura, 
                    TF.FC_COD AS nit_cliente, 
                    TC.KC_NOM AS nombre_cliente,
                    TC.KC_RAZON AS razon_social,
                    TC.KC_DIG_VER AS digito_verificacion,
                    TC.KC_DIR1 AS direccion,
                    TC.KC_DIR2 AS direccion_2,
                    TC.KC_CIU AS ciudad,
                    CI.CI_DEPT AS departamento, -- nuevo campo
                    TC.KC_DIR_INT AS email,
                    TC.KC_TEL1 AS telefono
                FROM 
                    TKFACTURAS TF
                JOIN 
                    TKCLIENTES TC ON TF.FC_COD = TC.KC_NIT
                LEFT JOIN 
                    TXCIUDADES CI ON TC.KC_CIU = CI.CI_CIUDAD
                WHERE 
                    TF.FC_TIPO = 'FEE' 
                    AND TF.FC_NUM = :numeroFactura
            ", ['numeroFactura' => $numeroFactura]);


            if (empty($resultado)) {
                return redirect()->back()->with('modal_error', 'El número de factura no existe.');
            }

            return view('ivan.consultaFacturaCliente', compact('resultado'));
        } catch (\Exception $e) {
            return redirect()->back()->with('modal_error', 'Ha ocurrido un error inesperado. Por favor, inténtalo de nuevo.');
        }
    }

    public function indexConsultaClientePorPdc()
    {
        return view('ivan.indexConsultaPdcCliente');
    }

    public function consultaClientePorPdc(Request $request)
    {
        try {
            $request->validate([
                'numero_doc' => 'required|integer',
            ], [
                'numero_doc.required' => 'El campo número de pedido es obligatorio.',
                'numero_doc.integer' => 'El número de pedido debe ser un valor numérico.',
            ]);

            $numeroPedido = $request->numero_doc;

            $resultado = DB::connection('oracle')->select("
                SELECT 
                    P.idpedido AS numero_pedido, 
                    P.idclien AS nit_cliente, 
                    C.KC_NOM AS nombre_cliente,
                    C.KC_RAZON AS razon_social,
                    C.KC_DIG_VER AS digito_verificacion,
                    C.KC_DIR1 AS direccion,
                    C.KC_DIR2 AS direccion_2,
                    C.KC_CIU AS ciudad,
                    CI.CI_DEPT AS departamento,
                    C.KC_DIR_INT AS email,
                    C.KC_TEL1 AS telefono
                FROM 
                    crm_pedido_gen P
                JOIN 
                    TKCLIENTES C ON C.KC_NIT = SUBSTR(P.idclien, 1, 14)
                LEFT JOIN 
                    TXCIUDADES CI ON C.KC_CIU = CI.CI_CIUDAD
                WHERE 
                    P.tipodoc = 'PDC' 
                    AND P.idpedido = :numeroPedido
            ", ['numeroPedido' => $numeroPedido]);


            if (empty($resultado)) {
                return redirect()->back()->with('modal_error', 'El número de pedido no existe.');
            }

            return view('ivan.consultaPdcCliente', compact('resultado'));
        } catch (\Exception $e) {
            return redirect()->back()->with('modal_error', 'Ha ocurrido un error inesperado. Por favor, inténtalo de nuevo.');
        }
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
