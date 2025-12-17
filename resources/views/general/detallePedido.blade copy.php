@extends('layouts.layout')

@section('content')
    <div class="container">
        <h2>Detalles del Pedido {{ $idPedido }}</h2>
        <table id="tablaDetallePedido" class="table table-striped">
            <thead>
                <tr>
                    <th>N° Fila</th>
                    <th scope="col">ID Producto <br> <input type="text" id="filtroProducto" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th scope="col">Cantidad <br> <input type="text" id="filtroCantidad" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th scope="col">Descuento <br> <input type="text" id="filtroDescuento" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th scope="col">Impuesto <br> <input type="text" id="filtroImpuesto" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th scope="col">Precio <br> <input type="text" id="filtroPrecio" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th scope="col">Lista de Precio <br> <input type="text" id="filtroListaPrecio" class="form-control form-control-sm" placeholder="Filtrar"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detallesPedido as $detalle)
                    <tr>
                        <td>{{ $loop->iteration }}</td> 
                        <td>{{ $detalle->codigo_producto }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ $detalle->descuento }}</td>
                        <td>{{ $detalle->impuesto }}</td>
                        <td>{{ $detalle->precio }}</td>
                        <td>{{ $detalle->lista_precio }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inicializar la tabla DataTable
            var tablaDetallePedido = $('#tablaDetallePedido').DataTable({
                responsive: false,
                "language": {
                    "lengthMenu": "Ver _MENU_ elementos por página",
                    "zeroRecords": "Sin datos",
                    "info": "Ver página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay datos disponibles",
                    "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                    'search': 'Buscar:',
                    'paginate': {'next': 'Siguiente', 'previous': 'Anterior'}
                },
                "dom": 'lrtip', // Orden de los componentes de la tabla
                "columns": [
                    null, // Primera columna sin filtro
                    null,
                    null,
                    null,
                    null,
                    null
                ]
            });

            // Agregar filtros a cada columna
            $('#tablaDetallePedido thead th input').on('keyup change', function () {
                tablaDetallePedido
                    .column($(this).parent().index() + ':visible')
                    .search(this.value)
                    .draw();
            });
        });
    </script>
@endsection
