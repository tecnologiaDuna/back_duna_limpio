<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportacionesController extends Controller
{
    public function indexConsultaImportaciones()
    {
        return view('importaciones.indexConsultaImportaciones');
    }

    public function consultaImportaciones(Request $request)
    {
        $articulo = strtoupper(trim($request->input('articulo')));

        $importaciones = DB::connection('oracle')->select("
            SELECT
                \"Articulo\",
                \"Nombre Articulo\" AS nombre_articulo,
                \"Fecha\",
                \"Numero\",
                \"Cantidad\",
                \"Entradas\",
                \"NOMBRE\" AS proveedor
            FROM VII_HOJA_VIDA_ARTICULOS
            WHERE \"Tipo\" = 'CI'
              AND \"Articulo\" = '$articulo'
              AND \"ZONA\" BETWEEN 0 AND 99
              AND \"NIT\" BETWEEN ' ' AND '99999999999999'
              AND \"Numero\" BETWEEN 0 AND 9999999999
            ORDER BY \"Fecha\" ASC
        ");

        return view('importaciones.consultaImportaciones', compact('importaciones'));
    }
}
