@extends('layouts.layout')

 @section('content')
        <div class="card-body" style="overflow-x: auto;">
            <table id="tabla" name="tabla" class="table table-striped">
                <thead>
                    <tr>
                        <th>CÓDIGO</th>
                        <th>DESCRIPCIÓN</th> 
                        <th>MARCA</th>
                        <th>INVENTARIO</th>
                        <th>PRESENTACIÓN</th>
                        <th>UNIDAD PRESENTACIÓN</th>
                        <th>COSTO</th>
                        <th>PRECIO LISTA 1</th> 
                        <th>PRECIO LISTA 2</th>                 
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventario as $producto)
                    <tr>
                        <td><strong></strong> {{ $producto->mi_artic }}</td>
                        <td><strong></strong> {{ $producto->mi_desc }}</td>
                        <td><strong></strong> {{ $producto->mi_marca }}</td>
                        <td><strong></strong> {{ $producto->mi_act }}</td>
                        <td><strong></strong> {{ $producto->mi_presen1 }}</td>
                        <td><strong></strong> {{ $producto->mi_presen2 }}</td>
                        <td><strong></strong> {{ $producto->mi_costo_1 }}</td>
                        <td><strong></strong> {{ $producto->mi_venta_1 }}</td>
                        <td><strong></strong> {{ $producto->mi_venta_2 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
@endsection

@section('titulo','Duna | Informe productos')