@extends('adminlte::page')

@section('title', 'Inventario - Index')

@section('content_header')
    <h1>Página inicial inventario</h1>
@stop

@section('content')
<form method="GET" action="{{ route('crearExistencia') }}">
@csrf
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Producto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="producto" id="producto">
                                    @foreach($productos as $producto)
                                    <option value="{{$producto->mi_artic}}">{{$producto->mi_artic}}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@stop

@section('css')

@stop

@section('js')

@stop
