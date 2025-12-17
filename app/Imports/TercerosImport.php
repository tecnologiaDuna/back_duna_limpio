<?php

namespace App\Imports;

use App\Models\Terceros;
use Maatwebsite\Excel\Concerns\ToModel;

class TercerosImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Terceros([
                'nit'           => $row[0],
                'sucursal'      => $row[1],
                'd_verifi'      => $row[2],
                'nombre'        => $row[3],
                'tipo'          => $row[4],
                'direccion'     => $row[5],
                'ciudad'        => $row[6],
                'fax'           => $row[7],
                'telefono1'     => $row[8],
                'telefono2'     => $row[9],
                'telefono3'     => $row[10],
                'telefono4'     => $row[11],
                'apartado'      => $row[12],
                'clasificacion' => $row[13],
                'contacto'      => $row[14],
                'apertura'      => $row[15],
                'cupo'          => $row[16],
                'precio'        => $row[17],
                'calificacion'  => $row[18],
                'cuenta'        => $row[19],
                'observacion'   => $row[20],
                'vendedor'      => $row[21]
        ]);
    }
}
