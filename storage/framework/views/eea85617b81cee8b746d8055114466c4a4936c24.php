

 <?php $__env->startSection('content'); ?>
        <div class="card-body" style="overflow-x: auto;">
            <table id="tabla" name="tabla" class="table table-striped">
                <thead>
                    <tr>
                        <th>CÓDIGO</th>
                        <th>DESCRIPCIÓN</th> 
                        <th>MARCA</th>
                        <th>INVENTARIO</th>
                        <th>PRESENTACIÓN</th>
                        <th>UNIDAD PRESENTACIÓN</th>
                        <th>COSTO</th>
                        <th>PRECIO LISTA 1</th> 
                        <th>PRECIO LISTA 2</th>                 
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $inventario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><strong></strong> <?php echo e($producto->mi_artic); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_desc); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_marca); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_act); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_presen1); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_presen2); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_costo_1); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_venta_1); ?></td>
                        <td><strong></strong> <?php echo e($producto->mi_venta_2); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Informe productos'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/consultaInventarioProductos.blade.php ENDPATH**/ ?>