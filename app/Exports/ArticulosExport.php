<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ArticulosExport implements FromCollection, WithHeadings
{
    protected $articulos;

    public function __construct($articulos)
    {
        $this->articulos = $articulos;
    }

    public function collection()
    {
        return $this->articulos;
    }

    public function headings(): array
    {
        return [
            'Número',
            'Secuencia',
            'Fecha',
            'Artículo',
            'Nombre Artículo',
            'Bodega 1',
            'Bodega 2',
            'Lote',
            'Cantidad',
            'Valor Venta',
            'Entradas',
            'Salidas',
            'Zona',
            'NIT',
            'Nombre',
            'Costo Promedio',
            'Costo Unitario',
            'Costo Total',
            'Tipo',
            'Nombre Tipo',
        ];
    }
}
