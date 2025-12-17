@extends('adminlte::page')

@section('title', 'Inventario - Existencias')

@section('content_header')
    <h1>Detalle de existencias por producto - {{$idProducto}}</h1>
@stop

@section('content')

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cod ubicacion</th>
                        <th>Cajas</th>
                        <th>Und</th>
                        <th>Und total</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($detalle as $det)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$det->codUbicacion}}</td>
                        <td>{{$det->cajas}}</td>
                        <td>{{$det->unidades}}</td>
                        <td>{{$det->totalUnidades}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{url('/agregarExistencia/'.$idProducto)}}" class="btn btn-primary">AGREGAR INVENTARIO</a>

@stop

@section('css')

@stop

@section('js')

@stop
