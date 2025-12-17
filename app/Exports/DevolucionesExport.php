<?php

namespace App\Exports;

use App\Models\Devolucion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DevolucionesExport implements FromCollection, WithHeadings
{
    protected $devoluciones;

    public function __construct($devoluciones)
    {
        $this->devoluciones = $devoluciones;
    }

    public function collection()
    {
        return $this->devoluciones;
    }

    public function headings(): array
    {
        return [
            'Id',
            'Artículo',
            'Cantidad',
            'Facturas',
            'Precio',
            'Zona',
            'Lista de Precio',
            'Condición de Pago',
            'Motivo',
            'Estado producto',
            'Notas',
            'Foto',
            'Fecha creación',
            'Fecha actualización'
        ];
    }

    public function map($devolucion): array
    {
        return [
            $devolucion->id,
            $devolucion->articulo,
            $devolucion->cantidad,
            $devolucion->factura,
            $devolucion->precio,
            $devolucion->zona,
            $devolucion->lista_precio,
            $devolucion->condicion_pago,
            $devolucion->motivo,
            $devolucion->estado_producto,
            $devolucion->notas,
            $devolucion->foto,
            $devolucion->created_at,
            $devolucion->updated_at
        ];
    }
}
