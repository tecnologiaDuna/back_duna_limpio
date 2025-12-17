<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClientesExport implements FromCollection, WithHeadings
{
    protected $infoClientes;

    public function __construct($infoClientes)
    {
        $this->infoClientes = $infoClientes;
    }

    public function collection()
    {
        return collect($this->infoClientes);
    }

    public function headings(): array
    {
        return [
            'TIPO',
            'NÚMERO',
            'FECHA EMISIÓN',
            'FECHA VENCIMIENTO',
            'DÍAS FACT',
            'VALOR FACTURA',
            'SALDO',
            'ULT. RECIBO',
            'FECHA RECIBO',
            'DÍAS PAGO',
        ];
    }
}
