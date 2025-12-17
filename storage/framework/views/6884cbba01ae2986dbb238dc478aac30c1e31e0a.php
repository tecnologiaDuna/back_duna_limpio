

<?php $__env->startSection('content'); ?>
    <div class="mb-3">
        <!-- Agrega el campo de selección para modificar la cantidad de registros por página -->
        <label for="cantidadPorPagina">Registros por página:</label>
        <select id="cantidadPorPagina" class="form-control form-control-sm w-auto">
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
            <option value="-1">Mostrar todos</option>
        </select>
    </div>

    <div class="card-body" style="overflow-x: auto;">
        <!-- Agrega el input para el buscador -->
        <table id="tabla" class="table table-striped">
            <thead>
                <tr>
                    <th>N° FILA</th>
                    <th>FECHA <br> <input type="text" id="filtroArticulo" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>PDC <br> <input type="text" id="filtroArticulo" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>DESCRIPCION <br> <input type="text" id="filtroDescripcion" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>ID_CLIENTE <br> <input type="text" id="filtroTipo" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>COD_VENDEDOR <br> <input type="text" id="filtroNro" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>LISTA_PRECIO <br> <input type="text" id="filtroFecha" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>USUARIO_CREADOR <br> <input type="text" id="filtroCantidad" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>COND_PAGO <br> <input type="text" id="filtroBodega" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>DESCUENTO <br> <input type="text" id="filtroBodega" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>OBS_CARTERA <br> <input type="text" id="filtroBodega" class="form-control form-control-sm" placeholder="Filtrar"></th>
                    <th>VER</th> <!-- Agregar columna para el botón VER -->
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $consultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consulta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td> 
                        <td><?php echo e($consulta->created_at); ?></td>
                        <td><?php echo e($consulta->idpedido); ?></td>
                        <td><?php echo e($consulta->tipodoc); ?></td>
                        <td><?php echo e($consulta->idclien); ?></td>
                        <td><?php echo e($consulta->codvendedor); ?></td>
                        <td><?php echo e($consulta->listaprecios); ?></td>
                        <td><?php echo e($consulta->usuariocrea); ?></td>
                        <td><?php echo e($consulta->condpago); ?></td>
                        <td><?php echo e($consulta->dscto); ?></td>
                        <td><?php echo e($consulta->obscarte); ?></td>
                        <td> <!-- Agregar botón VER con enlace al detalle del pedido -->
                            <a href="<?php echo e(route('verDetallesPedido', ['idPedido' => $consulta->idpedido])); ?>" class="btn btn-primary">VER</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script>
        $(document).ready(function() {
            var tabla = $('#tabla').DataTable({
                responsive: false,
                "lengthMenu": [20],
                "language": {
                    "lengthMenu": "Ver _MENU_ elementos por página",
                    "zeroRecords": "Sin datos",
                    "info": "Ver página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay datos disponibles",
                    "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                    'search': 'Buscar:',
                    'paginate': {'next': 'Siguiente', 'previous': 'Anterior'}
                },
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Exportar a Excel',
                        className: 'btn btn-success',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6]
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Imprimir',
                        className: 'btn btn-danger',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6]
                        }
                    }
                ]
            });

            // Agrega la funcionalidad de búsqueda
            $('#buscar').on('keyup', function() {
                tabla.search(this.value).draw();
            });

            // Cambiar la cantidad de registros por página
            $('#cantidadPorPagina').on('change', function() {
                tabla.page.len($(this).val()).draw();
            });

            // Agrega filtros a cada columna
            tabla.columns().every(function() {
                var that = this;

                $('input', this.header()).on('keyup change', function() {
                    if (that.search() !== this.value) {
                        that
                            .search(this.value)
                            .draw();
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Informe pedidos'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/consultaCartera.blade.php ENDPATH**/ ?>