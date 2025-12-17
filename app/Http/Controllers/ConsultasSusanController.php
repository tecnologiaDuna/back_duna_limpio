<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\ClientesExport;
use Maatwebsite\Excel\Facades\Excel;

class ConsultasSusanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function indexConsultaClientes()
    {
        return view('general.indexConsultaClientes');
    }

    public function consultaInventarioProductos(Request $request)
    {
        $codigoProducto = strtolower($request->numero_doc);

        $inventario = DB::connection('oracle')
            ->select("SELECT MI_ARTIC, MI_DESC, MI_ACT, MI_MARCA FROM TIARTICULOS WHERE LOWER(MI_ARTIC) = '$codigoProducto'");

        return view('general.consultaInventarioProductos', compact('inventario'));
    }

    // public function consultaInfoClientes(Request $request)
    // {
    //     $numero_doc = $request->numero_doc;
    //     $today = date("Ymd");

    //     // Obtener el nombre del cliente asociado al numero_doc
    //     $cliente = DB::connection('oracle')
    //         ->table('tkclientes')
    //         ->where('kc_nit', 'LIKE', '%' . $numero_doc . '%') // Usar LIKE
    //         ->first();

    //     // Si se encuentra un cliente, se obtiene su nombre, si no, asignamos un valor por defecto
    //     $nombreCliente = $cliente ? $cliente->kc_nom : 'Cliente desconocido';

    //     // Consulta para obtener la información de las facturas
    //     $infoClientes = DB::connection('oracle')
    //         ->select(
    //             "SELECT NVL(FC_TIPO,' ') AS tipo,
    //                     NVL(FC_NUM,0) AS numero,
    //                     NVL(FC_FCH,0) AS fecha_emision,
    //                     NVL(FC_FCH_VENCE,0) AS fecha_vencimiento,
    //                     CASE
    //                         WHEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0) > 0
    //                         THEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0)
    //                         ELSE 0
    //                     END AS dias_fact,
    //                     CASE
    //                         WHEN TD_TIPO_DOC = 'C'
    //                         THEN NVL(fc_valor,0) * -1
    //                         ELSE NVL(fc_valor,0)
    //                     END AS valor_factura,
    //                     CASE
    //                         WHEN TD_TIPO_DOC = 'C'
    //                         THEN NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0) * -1
    //                         ELSE NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0)
    //                     END AS saldo,
    //                     NVL(FC_TIPO_REC,'') || ' ' || NVL(FC_RECIBO,0) AS ult_recibo,
    //                     FC_FCH_REC AS fch_recibo,
    //                     CASE
    //                         WHEN FC_RECIBO <> ''
    //                         THEN 0
    //                         ELSE NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, FC_FCH_REC),0)
    //                     END AS dias_pago
    //             FROM TKFACTURAS
    //             LEFT JOIN TKTIPODOCUMENTOS 
    //                 ON TD_CLASE_DOC = '1' AND TD_TIPO = FC_TIPO
    //             WHERE FC_ZONA = '01' 
    //               AND FC_cod LIKE ?  -- Se usa el parámetro con LIKE
    //               AND FC_seqk = ' '
    //             ORDER BY FC_FCH ASC",
    //             ["%{$numero_doc}%"]
    //         ); // Aquí se pasa el valor de $numero_doc como parámetro

    //     // Pasar el nombre del cliente a la vista
    //     return view('general.consultaClientes', compact('infoClientes', 'nombreCliente'));
    // }


    // public function exportarClientes(Request $request)
    // {
    //     // Obtener el número de documento
    //     $numero_doc = $request->numero_doc;

    //     // Realizar la consulta para obtener el nombre del cliente basado en el número de documento
    //     $cliente = DB::connection('oracle')
    //         ->table('tkclientes')
    //         ->where('kc_nit', 'LIKE', '%' . $numero_doc)
    //         ->first();

    //     // Si encontramos un cliente, usamos su nombre, si no usamos un valor por defecto
    //     $nombreCliente = $cliente ? $cliente->kc_nom : 'Cliente_desconocido';

    //     // Realizar la consulta para obtener la información de los clientes
    //     $infoClientes = collect(DB::connection('oracle')->select("
    //         SELECT 
    //             NVL(FC_TIPO, ' ') AS tipo,
    //             NVL(FC_NUM, 0) AS numero,
    //             NVL(FC_FCH, 0) AS fecha_emision,
    //             NVL(FC_FCH_VENCE, 0) AS fecha_vencimiento,
    //             CASE
    //                 WHEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, TO_CHAR(SYSDATE, 'YYYYMMDD')), 0) > 0
    //                 THEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, TO_CHAR(SYSDATE, 'YYYYMMDD')), 0)
    //                 ELSE 0
    //             END AS dias_fact,
    //             CASE
    //                 WHEN TD_TIPO_DOC = 'C'
    //                 THEN NVL(fc_valor, 0) * -1
    //                 ELSE NVL(fc_valor, 0)
    //             END AS valor_factura,
    //             CASE
    //                 WHEN TD_TIPO_DOC = 'C'
    //                 THEN NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231), 0) * -1
    //                 ELSE NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231), 0)
    //             END AS saldo,
    //             NVL(FC_TIPO_REC, '') || ' ' || NVL(FC_RECIBO, 0) AS ult_recibo,
    //             FC_FCH_REC AS fch_recibo,
    //             CASE
    //                 WHEN FC_RECIBO <> ''
    //                 THEN 0
    //                 ELSE NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, FC_FCH_REC), 0)
    //             END AS dias_pago
    //         FROM TKFACTURAS
    //         LEFT JOIN TKTIPODOCUMENTOS 
    //             ON TD_CLASE_DOC = '1' AND TD_TIPO = FC_TIPO
    //         WHERE FC_ZONA = '01' 
    //           AND FC_cod LIKE ? 
    //           AND FC_seqk = ' '
    //         ORDER BY FC_FCH ASC
    //     ", ["%{$numero_doc}%"]));

    //     // Usar el nombre del cliente para el nombre del archivo
    //     $nombreArchivo = 'INFO_FACT_' . $nombreCliente . '.xlsx';

    //     // Retornar la exportación con el nombre del cliente como parte del archivo
    //     return Excel::download(new ClientesExport($infoClientes), $nombreArchivo);
    // }


    public function consultaInfoClientes(Request $request)
    {
        $numero_doc = $request->numero_doc;
        $today = date("Ymd");

        $cliente = DB::connection('oracle')
            ->table('tkclientes')
            ->where('kc_nit', 'LIKE', '%' . $numero_doc . '%') // Usar LIKE
            ->first();

        $nombreCliente = $cliente ? $cliente->kc_nom : 'Cliente desconocido';

        $infoClientes = DB::connection('oracle')
            ->select(
                "SELECT NVL(FC_TIPO,' ') AS tipo,
                        NVL(FC_NUM,0) AS numero,
                        NVL(FC_FCH,0) AS fecha_emision,
                        NVL(FC_FCH_VENCE,0) AS fecha_vencimiento,
                        CASE
                            WHEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0) > 0
                            THEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0)
                            ELSE 0
                        END AS dias_fact,
                        CASE
                            WHEN TD_TIPO_DOC = 'C'
                            THEN NVL(fc_valor,0) * -1
                            ELSE NVL(fc_valor,0)
                        END AS valor_factura,
                        CASE
                            WHEN TD_TIPO_DOC = 'C'
                            THEN NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0) * -1
                            ELSE NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0)
                        END AS saldo,
                        NVL(FC_TIPO_REC,'') || ' ' || NVL(FC_RECIBO,0) AS ult_recibo,
                        FC_FCH_REC AS fch_recibo,
                        CASE
                            WHEN FC_RECIBO <> ''
                            THEN 0
                            ELSE NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, FC_FCH_REC),0)
                        END AS dias_pago
                FROM TKFACTURAS
                LEFT JOIN TKTIPODOCUMENTOS 
                    ON TD_CLASE_DOC = '1' AND TD_TIPO = FC_TIPO
                WHERE 
                --FC_ZONA = '01' AND 
                FC_cod LIKE ? 
                  AND FC_seqk = ' '
                ORDER BY FC_FCH ASC",
                ["%{$numero_doc}%"]
            );

        // $promedioDiasPago = collect($infoClientes)
        //     ->where('tipo', 'FEE')
        //     ->avg('dias_pago');

        $promedioDiasPago = collect($infoClientes)
            ->where('tipo', 'FEE') // Filtra por tipo FEE
            ->where('fch_recibo', '!=', 0) // Asegura que fch_recibo sea diferente de 0
            ->sortByDesc('fch_recibo') // Ordena por fecha de recibo descendente
            ->take(3) // Toma las 3 últimas facturas
            ->avg('dias_pago'); // Calcula el promedio de los días de pago


        return view('general.consultaClientes', compact('infoClientes', 'nombreCliente', 'numero_doc', 'promedioDiasPago'));
    }


    public function exportarExcel(Request $request)
    {
        $numero_doc = $request->numero_doc;

        $cliente = DB::connection('oracle')
            ->table('tkclientes')
            ->where('kc_nit', 'LIKE', '%' . $numero_doc . '%') // Usar LIKE
            ->first();

        $nombreCliente = $cliente ? ucwords(strtolower($cliente->kc_nom)) : 'Cliente desconocido';

        $infoClientes = DB::connection('oracle')
            ->select(
                "SELECT NVL(FC_TIPO,' ') AS tipo,
                    NVL(FC_NUM,0) AS numero,
                    NVL(FC_FCH,0) AS fecha_emision,
                    NVL(FC_FCH_VENCE,0) AS fecha_vencimiento,
                    CASE
                        WHEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0) > 0
                        THEN NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH,TO_CHAR(SYSDATE, 'YYYYMMDD')),0)
                        ELSE 0
                    END AS dias_fact,
                    CASE
                        WHEN TD_TIPO_DOC = 'C'
                        THEN NVL(fc_valor,0) * -1
                        ELSE NVL(fc_valor,0)
                    END AS valor_factura,
                    CASE
                        WHEN TD_TIPO_DOC = 'C'
                        THEN NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0) * -1
                        ELSE NVL(FUK_SALDO_FACTURA(FC_TIPO, FC_NUM, 20991231),0)
                    END AS saldo,
                    NVL(FC_TIPO_REC,'') || ' ' || NVL(FC_RECIBO,0) AS ult_recibo,
                    FC_FCH_REC AS fch_recibo,
                    CASE
                        WHEN FC_RECIBO <> ''
                        THEN 0
                        ELSE NVL(FUX_CALCULAR_DIAS_VENCIDO(FC_FCH, FC_FCH_REC),0)
                    END AS dias_pago
            FROM TKFACTURAS
            LEFT JOIN TKTIPODOCUMENTOS 
                ON TD_CLASE_DOC = '1' AND TD_TIPO = FC_TIPO
            WHERE FC_ZONA = '01' 
              AND FC_cod LIKE ?  -- Se usa el parámetro con LIKE
              AND FC_seqk = ' '
            ORDER BY FC_FCH ASC",
                ["%{$numero_doc}%"]
            );

        // Exportar a Excel
        return Excel::download(new ClientesExport($infoClientes), 'Facturas ' . $nombreCliente . '.xlsx');
    }
}
