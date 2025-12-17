<!DOCTYPE html>
<html>
<head>
    <title>Devoluciones</title>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .table td, .table th {
            font-size: 10px; /* Tamaño de fuente más pequeño */
            word-wrap: break-word;
            border: 1px solid #dee2e6; /* Agregar bordes a todas las celdas */
            padding: 8px; /* Espaciado interno */
        }
        .table th {
            white-space: normal; /* Permitir que las palabras se envuelvan */
            text-align: left;
            border-right: 1px solid #dee2e6; /* Línea entre columnas */
        }
        .table th span {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center">Devoluciones</h2>
                <?php if(count($devoluciones) > 0): ?>
                    <table class="table" style="width: 100%; table-layout: fixed;">
                        <thead>
                            <tr>
                                <th style="width: 8%;"><span>ID</span></th>
                                <th style="width: 14%;"><span>Artículo</span></th>
                                <th style="width: 14%;"><span>Cantidad</span></th>
                                <th style="width: 14%;"><span>Factura</span></th>
                                <th style="width: 14%;"><span>Precio</span></th>
                                <th style="width: 11%;"><span>Zona</span></th>
                                <th style="width: 13%;"><span>Lista de Precio</span></th>
                                <th style="width: 13%;"><span>Condición de Pago</span></th>
                                <th style="width: 11%;"><span>Motivo</span></th>
                                <th style="width: 11%;"><span>Estado prodcuto</span></th>
                                <th style="width: 11%;"><span>Notas</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $id = 1; ?> <!-- Inicializar contador -->
                            <?php $__currentLoopData = $devoluciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $devolucion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($id++); ?></td> <!-- Mostrar el ID personalizado -->
                                    <td><?php echo e($devolucion['articulo']); ?></td>
                                    <td><?php echo e($devolucion['cantidad']); ?></td>
                                    <td><?php echo e($devolucion['factura']); ?></td>
                                    <td><?php echo e($devolucion['precio']); ?></td>
                                    <td><?php echo e($devolucion['zona']); ?></td>
                                    <td><?php echo e($devolucion['lista_precio']); ?></td>
                                    <td><?php echo e($devolucion['condicion_pago']); ?></td>
                                    <td><?php echo e($devolucion['motivo']); ?></td>
                                    <td><?php echo e($devolucion['estado_producto']); ?></td>
                                    <td><?php echo e($devolucion['notas']); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">No hay devoluciones para mostrar.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/web/pdf/cobropdf.blade.php ENDPATH**/ ?>