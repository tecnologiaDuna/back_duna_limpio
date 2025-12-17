@extends('layouts.layout')

@section('content')
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f7fc;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 20px;
    }

    form div {
        display: flex;
        align-items: center;
    }

    form label {
        margin-right: 10px;
        font-weight: bold;
        font-size: 14px;
    }

    form input[type="date"] {
        padding: 8px;
        margin-right: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    form button {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    form button:hover {
        background-color: #218838;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    th {
        background-color: #f2f2f2;
        color: #333;
        font-weight: bold;
    }

    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }

    .no-results {
        text-align: center;
        font-size: 18px;
        color: #999;
    }
</style>

<div class="container">
    <form action="{{ route('exportar.articulo') }}" method="GET">
        <input type="hidden" name="numero_doc" value="{{ $resultado[0]->articulo }}">
        <div>
            <label for="fecha_inicio">Fecha Inicio:</label>
            <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}">
        </div>
        <div>
            <label for="fecha_fin">Fecha Fin:</label>
            <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}">
        </div>
        <div>
            <button type="submit" class="btn btn-success">Exportar a Excel</button>
        </div>
    </form>

    @if(!empty($resultado))
        <h2>RESULTADO PARA EL ARTÍCULO {{ $resultado[0]->articulo }}</h2>
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Secuencia</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Artículo</th>
                    <th>Nombre Artículo</th>
                    <th>Bodega 1</th>
                    <th>Bodega 2</th>
                    <th>Lote</th>
                    <th>Cantidad</th>
                    <th>Valor Venta</th>
                    <th>Entradas</th>
                    <th>Salidas</th>
                    <th>Zona</th>
                    <th>NIT</th>
                    <th>Nombre</th>
                    <th>Costo Promedio</th>
                    <th>Costo Unitario</th>
                    <th>Costo Total</th>
                    <th>Nombre Tipo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resultado as $fila)
                    <tr>
                        <td>{{ $fila->numero }}</td>
                        <td>{{ $fila->seq }}</td>
                        <td>{{ \Carbon\Carbon::parse($fila->fecha)->format('Y/m/d') }}</td>
                        <td>{{ $fila->tipo }}</td>
                        <td>{{ $fila->articulo }}</td>
                        <td>{{ $fila->nombre_articulo }}</td>
                        <td>{{ $fila->bodega1 }}</td>
                        <td>{{ $fila->bodega2 }}</td>
                        <td>{{ $fila->lote }}</td>
                        <td>{{ $fila->cantidad }}</td>
                        <td>${{ $fila->vr_venta }}</td>
                        <td>{{ $fila->entradas }}</td>
                        <td>{{ $fila->salidas }}</td>
                        <td>{{ $fila->zona }}</td>
                        <td>{{ $fila->nit }}</td>
                        <td>{{ $fila->nombre }}</td>
                        <td>{{ $fila->mv2_vr_costo_pr }}</td>
                        <td>{{ $fila->mv2_vr_costou_db }}</td>
                        <td>{{ $fila->mv2_vr_costot_db }}</td> 
                        <td>{{ $fila->nombre_tipo }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="no-results">No se encontraron resultados para el artículo proporcionado.</p>
    @endif
</div>
@endsection
