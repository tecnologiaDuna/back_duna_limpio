 @extends('layouts.layout')

 @section('content')
<form class="form-horizontal" role="form" method="post" action="{{ url('clientesUpdate')}}" enctype="multipart/form-data">
    {{ csrf_field() }}
        @foreach($clientes as $tercero)
        <div class="card-body">
            <table width="60%" class="table">
                <tbody>
                    <tr>
                        <td>id</td><td><input type="text" name="id" value="{{$tercero->id}}" readonly></td>
                    </tr>
                    <tr>
                        <td>nit</td><td><input type="text" name="nit" value="{{$tercero->nit}}"></td>
                    </tr>
                    <tr>
                        <td>razon social</td><td><input type="text" name="razonSocial" value="{{$tercero->razonSocial}}"></td>
                    </tr>
                    <tr>
                        <td>direccion</td><td><input type="text" name="direccion" value="{{$tercero->direccion}}"></td>
                    </tr>
                    <tr>
                        <td>telefono</td><td><input type="text" name="telefono" value="{{$tercero->telefono}}"></td>
                    </tr>
                    <tr>
                        <td>estado</td>
                        <td>
                            <select>
                                @if($tercero->estado == 1)
                                    <option value="1">ACTIVO</option>
                                    <option value="0">INACTIVO</option>
                                @elseif($tercero->estado == 0)
                                    <option value="1">ACTIVO</option>
                                    <option value="0">INACTIVO</option>
                                @endif
                            </select>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="form-group">
            <div class="col-sm-10">
                <input id="submit" name="submit" type="submit" value="EDITAR CLIENTE" class="btn btn-primary">
            </div>
        </div>
</form>
@endsection

@section('titulo','Duna | Listas precios')