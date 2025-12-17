<!-- resources/views/general/horarios.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horarios</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Asignar Horarios</h1>
        <form action="<?php echo e(route('asignarHorario')); ?>" method="POST" class="mb-4">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="cliente">Cliente:</label>
                <select name="cliente" id="cliente" class="form-control" required>
                    <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cliente->razonSocial); ?>"><?php echo e($cliente->razonSocial); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label for="hora">Hora:</label>
                <input type="time" name="hora" id="hora" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Asignar</button>
        </form>

        <h2>Horarios Asignados</h2>
        <ul class="list-group">
            <?php if(session('horarios')): ?>
                <?php $__currentLoopData = session('horarios'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $horario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo e($horario['cliente']); ?> - <?php echo e($horario['hora']); ?>

                        <form action="<?php echo e(route('borrarHorario', $index)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Borrar</button>
                        </form>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p class="text-muted">No hay horarios asignados.</p>
            <?php endif; ?>
        </ul>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/horarios.blade.php ENDPATH**/ ?>