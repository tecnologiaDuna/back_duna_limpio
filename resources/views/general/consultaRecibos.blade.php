 @extends('layouts.layout')
@section('content_header')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
@stop
 @section('content')

        <div class="card-body" style="overflow-x: auto;">
            <table id="tabla" name="tabla" class="table table-striped">
                <thead>
                    <tr>
                        <th>CÓDIGO VENDEDOR</th>
                        <th>FECHA</th>
                        
                    </tr>
                </thead>
                <tbody>
                @foreach($recibosComercial as $recibos)
                    <tr>
                        <td>{{$recibos->vende_recibo}}</td>
                        <td>{{$recibos->fecha}}</td>        
                        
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
            responsive: false,
            "lengthMenu": [20],
            "language": {
                "lengthMenu": "Ver _MENU_ elementos por página",
                "zeroRecords": "Sin datos",
                "info": "Ver página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay datos disponiles",
                "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                'search': 'Buscar:',
                'paginate':{'next':'Siguiente',
                            'previous':'Anterior'}
            }
        });
    </script>

@endsection

@section('titulo','Duna | Informe recibos')