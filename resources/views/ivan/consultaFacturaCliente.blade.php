@extends('layouts.layout')

@section('content')

@if(!empty($resultado))
<h2>RESULTADO PARA LA FACTURA FEE {{ $resultado[0]->numero_factura }}</h2>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: auto;
        text-align: center;
        border: 5px solid #ddd;
    }
    th {
        background-color: #f2f2f2;
    }
    td.nit-cliente {
        white-space: nowrap; /* Evita el salto de línea */
    }
</style>
<table>
    <thead>
        <tr>
            <th>Tipo Factura</th>
            <th>Número Factura</th>
            <th>NIT Cliente</th>
            <th>Nombre Cliente</th>
            <th>Razón social</th>
            <th>Dirección</th>
            <th>Dirección 2</th>
            <th>Ciudad</th>
            <th>Departamento</th>
            <th>E-MAIL</th>
            <th>Teléfono</th>
        </tr>
    </thead>
    <tbody>
        @foreach($resultado as $fila)
        <tr>
            <td>{{ 'FEE' }}</td>
            <td>{{ $fila->numero_factura }}</td>
            <td class="nit-cliente">
                {{ substr($fila->nit_cliente, 0, 14) . '-' . $fila->digito_verificacion }}
            </td>
            <td>{{ $fila->nombre_cliente }}</td>
            <td>{{ $fila->razon_social }}</td>
            <td>{{ $fila->direccion }}</td>
            <td>{{ $fila->direccion_2 ? $fila->direccion_2 : 'SIN DATOS' }}</td>
            <td>{{ $fila->ciudad }}</td>
            <td>{{ $fila->departamento ?? 'SIN DATOS' }}</td>
            <td>{{ $fila->email }}</td>
            <td>{{ $fila->telefono }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p>No se encontraron resultados para el número de factura proporcionado.</p>
@endif

@endsection

@section('titulo','Duna | Consulta Factura Cliente')
