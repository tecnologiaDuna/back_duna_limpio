

<?php $__env->startSection('content_header'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card-body" style="overflow-x:auto;">
    <table id="tabla" class="table table-striped text-center">
        <thead>
            <tr>
                <th>ARTÍCULO</th>
                <th>NOMBRE ARTÍCULO</th>
                <th>FECHA</th>
                <th>NÚMERO CI</th>
                <th>CANTIDAD</th>
                <!-- <th>ENTRADAS</th> -->
                <th>PROVEEDOR</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $importaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($imp->articulo); ?></td>
                <td><?php echo e($imp->nombre_articulo); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($imp->fecha)->format('d/m/Y')); ?></td>
                <td><?php echo e($imp->numero); ?></td>
                <td><?php echo e(number_format($imp->cantidad, 0, ',', '.')); ?></td>
                <!-- <td><?php echo e(number_format($imp->entradas, 0, ',', '.')); ?></td> -->
                <td><?php echo e($imp->proveedor); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabla').DataTable({
        language: {
            search: "Buscar:",
            paginate: { next: "Siguiente", previous: "Anterior" }
        },
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Exportar a Excel',
                className: 'btn btn-success'
            }
        ]
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Importaciones CI'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/importaciones/consultaImportaciones.blade.php ENDPATH**/ ?>