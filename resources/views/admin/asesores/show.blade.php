@extends('adminlte::page')

@section('title', 'Mostar Roles')

@section('content_header')
    <h1>Mostrar roles</h1>
@stop

@section('content')
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Opciones</th>
                        <th>Cedula</th>
                        <th>Id Vendedor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($asesores as $user)
                        <tr>
                            <td>{{$user->zona}}</td>
                            <td>{{$user->cedula}}</td>
                            <td>{{$user->nombre}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->telefono}}</td>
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
