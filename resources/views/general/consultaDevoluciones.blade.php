 @extends('layouts.layout')

 @section('content')

        <div class="card-body" style="overflow-x: auto;">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Articulo</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($devoluciones as $devolucion)
                    <tr>
                        <td>{{$devolucion->articulo}}</td>
                        <td>{{$devolucion->cantidad}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

@endsection

@section('titulo','Duna | Informe devoluciones')