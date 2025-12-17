@extends('layouts.layout')
@section('content_header')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">
@stop
 @section('content')
        <style>
            .custom-table-container {
                overflow-x: auto;
            }
        </style>

        <div class="card-body custom-table-container">
            <table id="tabla" name="tabla" class="table table-striped">
                <thead>
                    <tr>
                        <th>ARTÍCULO</th>
                        <th>GRUPO</th>
                        <th>DESCRIPCION</th>
                        <th>TIPO_DCTO</th>
                        <th>NRO_DCTO</th>
                        <th>FECHA</th>
                        <th>PRECIO_1</th>
                        <th>PRECIO_2</th>
                        <th>CANTIDAD</th>
                        <th>VR_UNIT</th>
                        <th>NIT_CLIENTE</th>
                        <th>NOM_CLIENTE</th>
                        <th>FORMA_PAGO</th>
                        <th>NOM_VENDEDOR</th>
                        <th>MV_ZONA</th>  
                    </tr>
                </thead>
                <tbody>
                @foreach($inventarios as $inventario)
                    <tr>
                        <td>{{$inventario->articulo}}</td>
                        <td>{{$inventario->grupo}}</td>
                       <td>{{$inventario->descripcion}}</td>
                       <td>{{$inventario->tipo_dcto}}</td>
                       <td>{{$inventario->nro_dcto}}</td>
                       <td>{{$inventario->fecha}}</td>
                       <td>{{$inventario->precio_1}}</td>
                       <td>{{$inventario->precio_2}}</td>
                       <td>{{$inventario->cantidad}}</td>
                       <td>{{$inventario->vr_unti}}</td>
                       <td>{{$inventario->nit_cliente}}</td>
                       <td>{{$inventario->nom_cliente}}</td>
                       <td>{{$inventario->forma_pago}}</td>
                       <td>{{$inventario->nom_vendedor}}</td>
                       <td>{{$inventario->mv_zona}}</td>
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
            "lengthMenu": [
                [10, 25, 50, -1], // 10, 25, 50 son las opciones normales, -1 significa "Mostrar todos"
                ["10 elementos", "25 elementos", "50 elementos", "Mostrar todos"]
            ],
            "language": {
                "lengthMenu": "Ver _MENU_ elementos por página",
                "zeroRecords": "Sin datos",
                "info": "Ver página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay datos disponibles",
                "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                'search': 'Buscar:',
                'paginate': {
                    'next': 'Siguiente',
                    'previous': 'Anterior'
                }
            }
        });
    </script>
    

@endsection

@section('titulo','Duna | Informe devoluciones')