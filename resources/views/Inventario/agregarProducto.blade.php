@extends('adminlte::page')

@section('title', 'Inventario - Index')

@section('content_header')
    <h1>Página inicial inventario</h1>
@stop

@section('content')
<form method="GET" action="{{ route('agregarProductoNuevo') }}">
@csrf
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Bodega</th>
                            <th>Pasillo</th>
                            <th>Bloque</th>
                            <th>Modulo</th>
                            <th>Nivel</th>
                            <th>Cajas</th>
                            <th>Und x caja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input readonly type="text" name="producto" value="{{$idProducto}}" id="producto">
                            </td>

                            <td>
                                <select name="bodega" id="bodega">
                                    @foreach($bodegas as $bodega)
                                    <option value="{{$bodega->id_bodega}}">{{$bodega->id_bodega}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="pasillo" id="pasillo">
                                    @foreach($pasillos as $pasillo)
                                    <option value="{{$pasillo->id_pasillo}}">{{$pasillo->id_pasillo}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="bloque" id="bloque">
                                    @foreach($bloques as $bloque)
                                    <option value="{{$bloque->id_bloque}}">{{$bloque->id_bloque}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="modulo" id="modulo">
                                    @foreach($modulos as $modulo)
                                    <option value="{{$modulo->id_modulo}}">{{$modulo->id_modulo}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="nivel" id="nivel">
                                    @foreach($niveles as $nivel)
                                    <option value="{{$nivel->id_nivel}}">{{$nivel->id_nivel}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="cajas">
                            </td>
                            <td>
                                <input type="number" name="unidades">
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
