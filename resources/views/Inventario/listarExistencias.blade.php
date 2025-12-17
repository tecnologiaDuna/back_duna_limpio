@extends('adminlte::page')

@section('title', 'Inventario - Existencias')

@section('content_header')
    <h1>Existencias</h1>
@stop

@section('content')

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Descripcion</th>
                        <th>Cajas</th>
                        <th>Und total</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($inventario as $invent)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$invent->idProducto}}</td>
                        <td>{{$invent->descProducto}}</td>
                        <td>{{$invent->cajas}}</td>
                        <td>{{$invent->totalUnidades}}</td>
                        <td>
                            <a href="{{url('/detalleExistencias/'.$invent->idProducto)}}" class="btn btn-primary" type="button">DETALLE</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
@stop

@section('css')

@stop

@section('js')

@stop
