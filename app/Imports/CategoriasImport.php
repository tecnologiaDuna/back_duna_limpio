<?php

namespace App\Imports;

use App\Models\ACategoria;
use App\Models\Devolucion;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoriasImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Devolucion([
            'id' => $row['id'],
            'numero_devolucion' => $row['numero_devolucion'],
            'nit' => $row['nit'],
            'razon_social' => $row['razon_social'],
            'ciudad' => $row['ciudad'],
            'direccion' => $row['direccion'],
            'articulo' => $row['articulo'],
            'nombre_articulo' => $row['nombre_articulo'],
            'cantidad' => $row['cantidad'],
            'factura' => $row['factura'],
            'precio' => $row['precio'],
            'zona' => $row['zona'],
            'lista_precio' => $row['lista_precio'],
            'condicion_pago' => $row['condicion_pago'],
            'motivo' => $row['motivo'],
            'estado_producto' => $row['estado_producto'],
            'total' => $row['total'],
            'notas' => $row['notas'],
            // 'foto' => $row['foto'],
            // 'foto_final' => $row['foto_final'],
        ]);
    }
}
