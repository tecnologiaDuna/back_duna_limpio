<?php

namespace App\Imports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductosImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Producto([
            'bodega'         => $row[0],
            'bod'            => $row[1],
            'descBodega'     => $row[2],
            'ubicacion'      => $row[3],
            'linea'          => $row[4],
            'linea2'         => $row[5],
            'descLinea'      => $row[6],
            'grupo'          => $row[7],
            'elemento'       => $row[8],
            'producto'       => $row[9],
            'referencia'     => $row[10],
            'descipcion'     => $row[11],
            'fecCompra'      => $row[12],
            'fecVenta'       => $row[13],
            'saldoProducto'  => $row[14],
            'saldos2'        => $row[15],
            'unidad'         => $row[16],
            'marca'          => $row[17],
            'codigoDeBarras' => $row[18],
            'listaPrecio1'   => $row[19],
        ]);
    }
}
