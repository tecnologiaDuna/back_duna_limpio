@extends('layouts.layout')

@section('content_header')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">CONSULTA FACTURACIÓN {{ $nombreCliente }}</h3>

        </div>
        <div class="card-body" style="overflow-x: auto;">
            <a href="{{ route('exportarExcel', ['numero_doc' => $numero_doc]) }}" class="btn btn-success mb-3">Exportar a Excel</a>
        
            @php
                $sumaValorFactura = collect($infoClientes)->sum('valor_factura');
                $sumaSaldo = collect($infoClientes)->sum('saldo');
            @endphp
        
            <table id="tabla" name="tabla" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">TIPO</th>
                        <th class="text-center">NÚMERO</th>
                        <th class="text-center">FECHA EMISIÓN</th>
                        <th class="text-center">FECHA VENCIMIENTO</th>
                        <th class="text-center">DÍAS FACT</th>
                        <th class="text-center">VALOR FACTURA</th>
                        <th class="text-center" style="width: 12%;">SALDO</th>
                        <th class="text-center">ULT. RECIBO</th>
                        <th class="text-center">FECHA RECIBO</th>
                        <th class="text-center" style="width: 8%;">DÍAS PAGO</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($infoClientes as $cliente)
                        <tr>
                            <td class="text-center">{{ $cliente->tipo }}</td>
                            <td class="text-center">{{ $cliente->numero }}</td>
                            <td class="text-center">{{ date('Y/m/d', strtotime($cliente->fecha_emision)) }}</td>
                            <td class="text-center">{{ date('Y/m/d', strtotime($cliente->fecha_vencimiento)) }}</td>
                            <td class="text-center">{{ $cliente->dias_fact }}</td>
                            <td class="text-center">$ {{ number_format($cliente->valor_factura, 0, ',', '.') }}</td>
                            <td class="text-center" style="width: 12%;">$ {{ number_format($cliente->saldo, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $cliente->ult_recibo }}</td>
                            <td class="text-center">
                                {{ $cliente->fch_recibo && $cliente->fch_recibo != '0' ? date('Y/m/d', strtotime($cliente->fch_recibo)) : '0' }}
                            </td>                            
                            <td class="text-center" style="width: 8%;">{{ $cliente->dias_pago }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">TOTAL</th>
                        <th class="text-center">$ {{ number_format($sumaValorFactura, 0, ',', '.') }}</th>
                        <th class="text-center">$ {{ number_format($sumaSaldo, 0, ',', '.') }}</th>
                        <th colspan="3"></th>
                    </tr>
                    <tr>
                        <th colspan="9" class="text-right">PROMEDIO DÍAS DE PAGO (FEE)</th>
                        <th class="text-center">{{ number_format($promedioDiasPago, 1, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.6/js/responsive.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tabla').DataTable({
                responsive: true,
                paging: true,
                pageLength: 50,
                lengthChange: false,
                autoWidth: false,
                order: [[2, 'asc']],
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.22/i18n/Spanish.json"
                }
            });
        });
    </script>
@endsection

@section('titulo', 'Duna | Informe de Productos')
