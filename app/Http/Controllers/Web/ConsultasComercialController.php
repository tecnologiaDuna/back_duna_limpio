<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasComercialController extends Controller
{

    public function informeVentas(Request $request)
    {

    $presupuestos = \DB::connection('oracle')
        ->select("SELECT B.PERIODO,
                        B.CODVENDEDOR,
                        B.VALOR,
                        SUM(A.VENTA_BRUTA) as VENTA, 
                        A.MV_VENDED
                    FROM CRM_PRESUPUESTO B
                    LEFT JOIN VII_VENTAS_TODOS A
                    ON B.CODVENDEDOR = A.MV_VENDED
                    WHERE A.FECHA BETWEEN '20221101' AND '20221131'
                  --  AND A.TIPO_DCTO BETWEEN 'DEE' AND 'DV' 
                    AND A.NRO_DCTO BETWEEN '0' AND '9999999999999' 
                    AND A.ARTICULO BETWEEN ' ' AND 'zzzzzzzzzzzzzzzz'
                    AND B.PERIODO LIKE '2022-11-%'
                    GROUP BY A.MV_VENDED,
                        B.PERIODO,
                        B.CODVENDEDOR,
                        B.VALOR");


            $ventas2 = \DB::connection('oracle')
    ->select("SELECT SUM(A.VENTA_BRUTA) as VENTA, 
        A.MV_VENDED
 FROM  VII_VENTAS_TODOS A
 WHERE A.FECHA LIKE '202211%'
 AND A.TIPO_DCTO BETWEEN 'DEE' AND 'DV' 
 AND A.NRO_DCTO BETWEEN '0' AND '9999999999999' 
 AND A.ARTICULO BETWEEN ' ' AND 'zzzzzzzzzzzzzzzz'
 GROUP BY A.MV_VENDED");

/*
            SELECT SUM(A.VENTA_BRUTA) as VENTA, 
                A.MV_VENDED
                 FROM  VII_VENTAS_TODOS A
                 WHERE FECHA LIKE '202211%'
                 AND TIPO_DCTO BETWEEN 'DEE' AND 'DV' 
                 AND NRO_DCTO BETWEEN '0' AND '9999999999999' 
                 AND ARTICULO BETWEEN ' ' AND 'zzzzzzzzzzzzzzzz'
                 GROUP BY MV_VENDED









    $presupuestos = \DB::connection('oracle')
    ->select("SELECT PERIODO, CODVENDEDOR, VALOR FROM CRM_PRESUPUESTO WHERE PERIODO LIKE '2022-11%'");


    $ventasTodo = \DB::connection('oracle')
    ->select("SELECT ARTICULO, 
        GRUPO, 
        DESCRIPCION, 
        TIPO_DCTO, 
        NRO_DCTO, 
        SECUENCIA, 
        FECHA, 
        PRECIO_1, 
        PRECIO_2, 
        CANTIDAD, 
        BODEGA,
        BODEGA2,
        VR_UNTI,
        VR_COSTO,
        VENTA_BRUTA,
        DCT1,
        DCT2,
        VR_VTA_NETA,
        MV_VENDED,
        NOM_VENDEDOR,
        NIT_CLIENTE,
        NOM_CLIENTE,
        CIUDAD,
        TELLEFONO,
        FORMA_PAGO,
        COD_DEVOL,
        NOM_DEVOLUCION
     FROM  VII_VENTAS_TODOS 
     WHERE FECHA BETWEEN '20220901' AND '20220930' 
     AND TIPO_DCTO BETWEEN 'DEE' AND 'DV' 
     AND NRO_DCTO BETWEEN '0' AND '9999999999999' 
     AND ARTICULO BETWEEN ' ' AND 'zzzzzzzzzzzzzzzz'");*/
  //  return response()->json($ventas2);
    return view('comercial.informeVentas', compact('presupuestos'));


    }
}
