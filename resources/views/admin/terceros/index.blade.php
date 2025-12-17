@extends('adminlte::page')

@section('title', 'Importar Terceros')

@section('content_header')
    <h1>Importar Terceros</h1>
@stop

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">

    <div class="card">
        <div class="card-header"> IMPORTAR TERCEROS</div>
        <div class="card-body">
            <form action="{{route('admin.terceros.store')}}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="file" name="terceros" required>
            <button>IMPORTAR</button>

            @if(Session::has('message'))
                <p>{{Session::get('message')}}</p>
            @endif
            </form>
        </div>
    </div>

            <div>
                <table id="tabla" name="tabla" class="table">
                    <thead class="thead-light">
                        <th>nit</th>
                        <th>nombre</th>
                        <th>direccion</th>
                        <th>ciudad</th>
                        <th>telefono1</th>
                        <th>telefono2</th>
                        <th>cupo</th>
                        <th>precio</th>
                        <th>observacion</th>
                        <th>vendedor</th>
                    </thead>
                    <tbody>
                        @foreach ($terceros as $tercero)
                            </tr>
                                <td>{{$tercero->nit}}-{{$tercero->d_verifi}}</td>
                                <td>{{$tercero->nombre}}</td>
                                <td>{{$tercero->direccion}}</td>
                                <td>{{$tercero->ciudad}}</td>
                                <td>{{$tercero->telefono1}}</td>
                                <td>{{$tercero->telefono2}}</td>
                                <td>{{$tercero->cupo}}</td>
                                <td>{{$tercero->precio}}</td>
                                <td>{{$tercero->observacion}}</td>
                                <td>{{$tercero->vendedor}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.6/js/responsive.bootstrap4.min.js"></script>

<script>
    $('#tabla').DataTable({
        responsive: true,
        "lengthMenu": [10,50,100,500,1000],
        "language": {
            "lengthMenu": "Ver MENU elementos por página",
            "zeroRecords": "Sin datos",
            "info": "Ver página PAGE de PAGES",
            "infoEmpty": "No hay datos disponiles",
            "infoFiltered": "(Filtrado de MAX registros totales)",
            'search': 'Buscar:',
            'paginate':{'next':'Siguiente',
                        'previous':'Anterior'}
        }
    });
</script>

@endsection
