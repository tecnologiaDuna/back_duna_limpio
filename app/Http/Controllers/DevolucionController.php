<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Devolucion;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DevolucionesExport;
use Illuminate\Support\Facades\Mail;
use App\Mail\DevolucionesEmail;
use App\Imports\CategoriasImport;
use Illuminate\Support\Facades\Log;

class DevolucionController extends Controller
{
    public function mostrarFormulario()
    {
        // Obtener los datos de la tabla TITABLASVARIAS
        $motivos = DB::connection('oracle')
            ->table('TITABLASVARIAS')
            ->select(DB::raw("VAR_RACOD || ' - ' || VAR_OANOM AS motivo"))
            ->orderBy('VAR_RACOD', 'asc')
            ->pluck('motivo', 'motivo');

        return view('devolucion.crear', compact('motivos'));
    }


    public function guardarDevolucion(Request $request)
    {
        // Validar los datos ingresados en el formulario
        $request->validate([
            'articulo.*' => 'required|string|max:255',
            'cantidad.*' => 'required|numeric',
            'factura.*' => 'required|string|max:255',
            'precio.*' => 'required|numeric',
            'zona.*' => 'required|string|max:255',
            'lista_precio.*' => 'nullable|string|max:255',
            'condicion_pago.*' => 'nullable|string|max:255',
            'motivo.*' => 'nullable|string|max:255',
            'estado_producto.*' => 'nullable|string|max:255',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Array para almacenar los ID de los artículos recién creados
        $nuevosArticulosIds = [];

        // Array para almacenar los nombres de las fotos ya guardadas por artículo
        $fotosPorArticulo = [];

        // Procesar y guardar cada artículo
        foreach ($request->articulo as $key => $value) {

            // Realizar la consulta para obtener la información faltante
            $result = DB::connection('oracle')
                ->select(
                    "SELECT
                    f.fc_cod AS Nit,
                    d.idref AS Articulo,
                    f.fc_num AS Factura,
                    d.precio AS Precio,
                    f.fc_zona AS Zona,
                    d.lista AS Lista_de_precio,
                    g.condpago AS Condicion_de_pago
                FROM
                    tkfacturas f
                INNER JOIN
                    crm_pedido_gen g ON f.fc_num_pedido = g.idpedido
                INNER JOIN
                    crm_pedido_det d ON g.idpedido = d.idpedido
                WHERE
                    f.fc_cod = ? AND
                    d.idref = ?",
                    [$request->nit, $request->articulo[$key]]
                );

            // Crear una instancia de Devolucion y asignar los valores
            $devolucion = new Devolucion();
            $devolucion->articulo = $request->articulo[$key];
            $devolucion->cantidad = $request->cantidad[$key];
            $devolucion->factura = $request->factura[$key];
            $devolucion->precio = $request->precio[$key];
            $devolucion->zona = $request->zona[$key];
            $devolucion->lista_precio = $request->lista_precio[$key];
            $devolucion->condicion_pago = $request->condicion_pago[$key];
            $devolucion->motivo = $request->motivo[$key];
            $devolucion->estado_producto = $request->estado_producto[$key];

            // Guardar la foto en la carpeta de cobros
            if ($request->hasFile('foto.' . $key)) {
                $foto = $request->file('foto.' . $key);
                $nombreFoto = 'foto_' . $devolucion->articulo;

                // Verificar si ya existe una foto para este artículo
                if (isset($fotosPorArticulo[$devolucion->articulo])) {
                    $numeroFoto = $fotosPorArticulo[$devolucion->articulo] + 1;
                    $nombreFoto .= '_' . $numeroFoto;
                } else {
                    $numeroFoto = 1;
                }

                $nombreFoto .= '.' . $foto->getClientOriginalExtension();
                $rutaFoto = $foto->storeAs('public/storage/pdf/cobros', $nombreFoto);
                $devolucion->foto = $rutaFoto;

                // Actualizar el número de foto para este artículo
                $fotosPorArticulo[$devolucion->articulo] = $numeroFoto;
            }
            $devolucion->notas = $request->notas;
            $devolucion->save();

            // Guardar el ID del artículo recién creado
            $nuevosArticulosIds[] = $devolucion->id;
        }

        // Obtener las devoluciones recién creadas
        $devoluciones = Devolucion::whereIn('id', $nuevosArticulosIds)->get();

        // Generar y guardar el archivo de Excel
        $excelFileName = now()->format('YmdHis') . '_devoluciones.xlsx';
        $excelFilePath = 'public/storage/pdf/cobros/' . $excelFileName;
        Excel::store(new DevolucionesExport($devoluciones), $excelFilePath);

        // Generar y guardar el archivo PDF
        $pdf = PDF::loadView('web.pdf.cobropdf', compact('devoluciones'));
        $rutaPdf = 'public/storage/pdf/cobros/' . now()->format('YmdHis') . '.pdf';
        $pdf->save(storage_path('app/' . $rutaPdf));

        // Obtener la ruta completa del archivo PDF
        $rutaCompletaPdf = storage_path('app/' . $rutaPdf);
        $rutaCompletaExcel = storage_path('app/' . $excelFilePath);

        // Envío del correo con los archivos adjuntos
        Mail::to('bosoriom7@hotmail.com')->send(new DevolucionesEmail(['pdfPath' => $rutaCompletaPdf, 'excelPath' => $rutaCompletaExcel]));

        // Redirigir de vuelta al formulario con un mensaje de éxito
        return redirect()->back()->with('success', 'Devoluciones guardadas correctamente.');
    }


    public function consultarArticulo(Request $request)
    {
        $nit = $request->nit;
        $articulo = $request->articulo;
        // Realizar la consulta para obtener los detalles del artículo
        $result = DB::connection('oracle')
            ->select("
                        SELECT
                            f.fc_cod AS Nit,
                            d.idref AS Articulo,
                            d.cant AS Cantidad,
                            f.fc_num AS Factura,
                            d.precio AS Precio,
                            f.fc_zona AS Zona,
                            d.lista AS Lista_de_precio,
                            g.condpago AS Condicion_de_pago
                        FROM
                            tkfacturas f
                        INNER JOIN
                            crm_pedido_gen g ON f.fc_num_pedido = g.idpedido
                        INNER JOIN
                            crm_pedido_det d ON g.idpedido = d.idpedido
                        WHERE
                            f.fc_cod LIKE '%$nit' AND
                            d.idref = '$articulo'
                            AND f.fc_fch >= TO_NUMBER(TO_CHAR(ADD_MONTHS(SYSDATE, -12), 'YYYYMMDD'))
                            AND f.fc_fch <= TO_NUMBER(TO_CHAR(SYSDATE, 'YYYYMMDD'))
                        ORDER BY
                            f.fc_num DESC
                    ");
        //dd($result);

        // Retornar los detalles del artículo en formato JSON
        return response()->json($result);
    }

    public function showUploadForm()
    {
        return view('devolucion.upload');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        $file = $request->file('file');
        $data = Excel::toArray(new CategoriasImport, $file)[0];

        return view('devolucion.upload', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id.*' => 'required',
                'numero_devolucion.*' => 'required',
                'nit.*' => 'required',
                'razon_social.*' => 'required',
                'ciudad.*' => 'required',
                'direccion.*' => 'required',
                'articulo.*' => 'required',
                'nombre_articulo.*' => 'required',
                'cantidad.*' => 'required|numeric',
                'factura.*' => 'required',
                'precio.*' => 'required|numeric',
                'zona.*' => 'required',
                'lista_precio.*' => 'required',
                'condicion_pago.*' => 'required',
                'motivo.*' => 'required',
                'estado_producto.*' => 'required',
                'total.*' => 'required|numeric',
                'notas.*' => 'required',
                // 'foto.*' => '',
                // 'foto_final.*' => '',
            ]);

            $devoluciones = $request->only([
                'id',
                'numero_devolucion',
                'nit',
                'razon_social',
                'ciudad',
                'direccion',
                'articulo',
                'nombre_articulo',
                'cantidad',
                'factura',
                'precio',
                'zona',
                'lista_precio',
                'condicion_pago',
                'motivo',
                'estado_producto',
                'total',
                'notas',
                // 'foto',
                // 'foto_final',
            ]);
            //dd($devoluciones);
            foreach ($devoluciones['numero_devolucion'] as $key => $numero_devolucion) {
                DB::connection('oracle_prueba')->table('devoluciones')->insert([
                    'id' => $devoluciones['id'][$key],
                    'numero_devolucion' => $numero_devolucion,
                    'nit' => $devoluciones['nit'][$key],
                    'razon_social' => $devoluciones['razon_social'][$key],
                    'ciudad' => $devoluciones['ciudad'][$key],
                    'direccion' => $devoluciones['direccion'][$key],
                    'articulo' => $devoluciones['articulo'][$key],
                    'nombre_articulo' => $devoluciones['nombre_articulo'][$key],
                    'cantidad' => $devoluciones['cantidad'][$key],
                    'facturass' => $devoluciones['factura'][$key],
                    'precio' => $devoluciones['precio'][$key],
                    'zona' => $devoluciones['zona'][$key],
                    'lista_precio' => $devoluciones['lista_precio'][$key],
                    'condicion_pago' => $devoluciones['condicion_pago'][$key],
                    'motivo' => $devoluciones['motivo'][$key],
                    'estado_producto' => $devoluciones['estado_producto'][$key],
                    'total' => $devoluciones['total'][$key],
                    'notas' => $devoluciones['notas'][$key],
                    // 'foto' => $devoluciones['foto'][$key],
                    // 'foto_final' => $devoluciones['foto_final'][$key],
                ]);
            }

            return redirect()->back()->with('success', 'Datos guardados en la base de datos.');
        } catch (\Exception $e) {
            Log::error('Error al guardar los datos: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Error al guardar los datos: ' . $e->getMessage()]);
        }
    }
}
