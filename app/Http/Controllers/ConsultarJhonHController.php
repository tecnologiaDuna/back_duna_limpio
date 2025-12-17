<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ArticulosExport;

class ConsultarJhonHController extends Controller
{

    public function indexConsultaArticulo()
    {
        return view('jhonh.indexConsultaArticulo');
    }


    public function consultaArticulo(Request $request)
    {
        try {
            $request->validate([
                'numero_doc' => 'required|string|max:20',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            ], [
                'numero_doc.required' => 'El campo número de artículo es obligatorio.',
                'numero_doc.string' => 'El número de artículo debe ser un valor alfanumérico.',
                'numero_doc.max' => 'El número de artículo no puede exceder los 20 caracteres.',
                'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',
                'fecha_fin.date' => 'La fecha de fin debe ser una fecha válida.',
                'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
            ]);

            $articulo = $request->numero_doc;
            $fechaInicio = $request->fecha_inicio;
            $fechaFin = $request->fecha_fin;

            $query = "
                SELECT 
                    \"Numero\", 
                    \"Seq\", 
                    \"Articulo\", 
                    \"Nombre Articulo\" AS nombre_articulo, 
                    \"Bodega1\", 
                    \"Bodega2\", 
                    \"Lote\", 
                    \"Cantidad\", 
                    \"Vr Venta\" AS vr_venta,
                    \"Entradas\", 
                    \"Salidas\", 
                    ZONA, 
                    NIT, 
                    NOMBRE, 
                    MV2_VR_COSTO_PR, 
                    MV2_VR_COSTOU_DB, 
                    MV2_VR_COSTOT_DB, 
                    \"Fecha\", 
                    \"Tipo\", 
                    \"Nombre Tipo\" AS nombre_tipo
                FROM 
                    VII_HOJA_VIDA_ARTICULOS
                WHERE 
                    \"Articulo\" = :articulo
            ";

            $bindings = ['articulo' => $articulo];

            if ($fechaInicio) {
                $query .= " AND \"Fecha\" >= :fecha_inicio";
                $bindings['fecha_inicio'] = date('Ymd', strtotime($fechaInicio));
            }
            if ($fechaFin) {
                $query .= " AND \"Fecha\" <= :fecha_fin";
                $bindings['fecha_fin'] = date('Ymd', strtotime($fechaFin));
            }

            $resultado = DB::connection('oracle')->select($query, $bindings);

            if (empty($resultado)) {
                return redirect()->back()->with('modal_error', 'No se encontraron registros para el artículo con los filtros aplicados.');
            }

            return view('jhonh.consultaArticulo', compact('resultado'));
        } catch (\Exception $e) {
            return redirect()->back()->with('modal_error', 'Ha ocurrido un error inesperado. Por favor, inténtalo de nuevo.');
        }
    }

    public function exportarArticulo(Request $request)
    {
        // Validación del artículo
        $request->validate([
            'numero_doc' => 'required|string|max:20',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $articulo = $request->numero_doc;
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;

        $query = "
            SELECT 
                \"Numero\", \"Seq\", \"Fecha\", \"Articulo\", \"Nombre Articulo\" AS nombre_articulo, 
                \"Bodega1\", \"Bodega2\", \"Lote\", \"Cantidad\", 
                \"Vr Venta\" AS vr_venta, \"Entradas\", \"Salidas\", ZONA, NIT, 
                NOMBRE, MV2_VR_COSTO_PR, MV2_VR_COSTOU_DB, MV2_VR_COSTOT_DB, 
                 \"Tipo\", \"Nombre Tipo\" AS nombre_tipo
            FROM 
                VII_HOJA_VIDA_ARTICULOS
            WHERE 
                \"Articulo\" = :articulo
        ";

        $bindings = ['articulo' => $articulo];

        if ($fechaInicio) {
            $query .= " AND \"Fecha\" >= :fecha_inicio";
            $bindings['fecha_inicio'] = date('Ymd', strtotime($fechaInicio));
        }
        if ($fechaFin) {
            $query .= " AND \"Fecha\" <= :fecha_fin";
            $bindings['fecha_fin'] = date('Ymd', strtotime($fechaFin));
        }

        $resultado = DB::connection('oracle')->select($query, $bindings);

        if (empty($resultado)) {
            return redirect()->back()->with('modal_error', 'El artículo no existe o no se encontraron registros con los filtros aplicados.');
        }

        $datos = collect($resultado)->map(function ($item) {
            return (array) $item;
        });

        return Excel::download(new ArticulosExport($datos), 'Hoja_de_vida_' . $articulo . '.xlsx');
    }
}
