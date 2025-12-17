 @extends('layouts.layout')

 @section('content')

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NIT</th>
                        <th>Nombre</th>
                        <th>Lista</th>
                        <th>Forma Pago</th>
                        <th>Fecha</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($terceros as $tercero)
                    <tr>
                        <td>{{$tercero->idclien}}</td>
                        <td>{{$tercero->tr_nom}}</td>
                        <td>{{$tercero->lista_precio}}</td>
                        <td>{{$tercero->forma_pago}}</td>
                        <td>{{$tercero->lp_fecha}}</td>
                        <td>
                            <a href="{{url('/actualizarTerceros/'.$tercero->idclien.'/'.$tercero->tr_nom.'/'.$tercero->forma_pago.'/'.$tercero->lista_precio)}}" class="btn btn-primary">EDITAR</a>                                
                            <a href="{{url('/eliminarTerceros/'.$tercero->idclien)}}" class="btn btn-danger" type="button">ELIMINAR</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

@endsection

@section('titulo','Duna | Listas precios')