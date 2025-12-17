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
                        <th>ARTÍCULO</th>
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
                @foreach($devoluciones as $devolucion)
                    <tr>
                        <td>{{$devolucion->articulo}}</td>
                       <td>{{$devolucion->descripcion}}</td>
                       <td>{{$devolucion->tipo_dcto}}</td>
                       <td>{{$devolucion->nro_dcto}}</td>
                       <td>{{$devolucion->fecha}}</td>
                       <td>{{$devolucion->precio_1}}</td>
                       <td>{{$devolucion->precio_2}}</td>
                       <td>{{$devolucion->cantidad}}</td>
                       <td>{{$devolucion->vr_unti}}</td>
                       <td>{{$devolucion->nit_cliente}}</td>
                       <td>{{$devolucion->nom_cliente}}</td>
                       <td>{{$devolucion->forma_pago}}</td>
                       <td>{{$devolucion->nom_vendedor}}</td>
                       <td>{{$devolucion->mv_zona}}</td>
                       

                        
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

@section('titulo','Duna | Informe devoluciones')