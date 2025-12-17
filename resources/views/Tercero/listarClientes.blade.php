 @extends('layouts.layout')

 @section('content')

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>nit</th>
                        <th>razon social</th>
                        <th>direccion</th>
                        <th>telefono</th>
                        <th>estado</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($clientes as $tercero)
                    <tr>
                        <td>{{$tercero->id}}</td>
                        <td>{{$tercero->nit}}</td>
                        <td>{{$tercero->razonSocial}}</td>
                        <td>{{$tercero->direccion}}</td>
                        <td>{{$tercero->telefono}}</td>
                        <td>{{$tercero->estado}}</td>
                        <td>
                            <a href="{{url('/listarClientesUpdate/'.$tercero->id)}}" class="btn btn-primary">EDITAR</a>                                
                            <a href="{{url('/eliminarTerceros/'.$tercero->idclien)}}" class="btn btn-danger" type="button">ELIMINAR</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

@endsection

@section('titulo','Duna | Listas precios')