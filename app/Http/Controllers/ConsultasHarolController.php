<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultasHarolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function indexConsultaInventarios()
    {
        return view('general.indexConsultaInventarioProductos');
    }

    public function consultaInventarioProductos(Request $request)
    {
        $codigoProducto = strtolower($request->numero_doc);

        $inventario = DB::connection('oracle')
            ->select("SELECT MI_ARTIC, MI_DESC, MI_ACT, MI_PRESEN1, MI_PRESEN2, MI_MARCA, MI_COSTO_1, MI_VENTA_1, MI_VENTA_2 FROM TIARTICULOS WHERE LOWER(MI_ARTIC) = '$codigoProducto'");

        return view('general.consultaInventarioProductos', compact('inventario'));
    }
}
