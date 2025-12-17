<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Reabastecimiento</h2>

    <?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <form method="GET" action="<?php echo e(route('reabastecimiento.index')); ?>" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <label for="pasillo" class="form-label">Filtrar por Pasillo:</label>
                <select name="pasillo" id="pasillo" class="form-control" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $pasillos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pasillo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pasillo); ?>" <?php echo e(request('pasillo') == $pasillo ? 'selected' : ''); ?>>
                            <?php echo e('Pasillo ' . (int) filter_var($pasillo, FILTER_SANITIZE_NUMBER_INT)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
    </form>
    

    
    <table class="table mt-4">
        <thead>
            <tr>
                <th>PASILLO</th>
                <th>POSICIÓN</th>
                <th>ARTÍCULO</th>
                <th># CAJAS</th>
                <th>ESTADO</th>
                <th>USUARIO</th>
                <th>ACCIÓN</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $reabastecimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reabastecimiento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr style="background-color: <?php echo e($reabastecimiento->estado == 'PENDIENTE' ? '#ffcccc' : '#ccffcc'); ?>">
                <td><?php echo e($reabastecimiento->pasillo); ?></td>
                <td><?php echo e($reabastecimiento->posicion); ?></td>
                <td><?php echo e($reabastecimiento->articulo); ?></td>
                <td><?php echo e($reabastecimiento->cantidad); ?></td>
                <td><?php echo e($reabastecimiento->estado); ?></td>
                <td><?php echo e($reabastecimiento->usuario->nombres); ?></td>
                <td>
                    <?php if($reabastecimiento->estado == 'PENDIENTE'): ?>
                    <form action="<?php echo e(route('reabastecimiento.update', $reabastecimiento->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <button type="submit" class="btn btn-success">Abastecer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/reabastecimiento/reabastecimiento.blade.php ENDPATH**/ ?>