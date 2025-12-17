<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Registro de Reabastecimiento</h2>

    <?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <form action="<?php echo e(route('reabastecimiento.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="row">
            <div class="col">
                <label for="pasillo">Pasillo</label>
                <select name="pasillo" id="pasillo" class="form-control" required>
                    <option value="">Seleccione un pasillo</option>
                    <?php for($i = 1; $i <= 7; $i++): ?>
                        <option value="P<?php echo e($i); ?>">P<?php echo e($i); ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col">
                <label for="posicion">Posición</label>
                <select name="posicion" id="posicion" class="form-control" required>
                    <option value="">Seleccione una posición</option>
                </select>
            </div>

            <div class="col">
                <label for="articulo">Artículo</label>
                <input type="text" name="articulo" class="form-control" placeholder="Artículo" required>
            </div>

            <div class="col">
                <label for="cantidad">Cantidad</label>
                <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" required>
            </div>

            <div class="col d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Agregar</button>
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
                    <?php if(in_array(13, $rolesUsuario)): ?> 
                        <?php if($reabastecimiento->estado == 'PENDIENTE'): ?>
                            <form action="<?php echo e(route('reabastecimiento.update', $reabastecimiento->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="btn btn-success">Abastecer</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pasilloSelect = document.getElementById('pasillo');
        const posicionSelect = document.getElementById('posicion');

        const posicionesPorPasillo = {
            "P1": ["P1X1", "P1X2", "P1X3", "P1X4", "P1X5", "P1X6", "P1Y1", "P1Y2", "P1Y3", "P1Y4", "P1Y5", "P1Y6", "P1Y7", "P1Y8"],
            "P2": ["P2X1", "P2X2", "P2X3", "P2X4", "P2X5", "P2X6", "P2Y1", "P2Y2", "P2Y3", "P2Y4", "P2Y5", "P2Y6"],
            "P3": ["P3X1", "P3X2", "P3X3", "P3X4", "P3X5", "P3X6", "P3Y1", "P3Y2", "P3Y3", "P3Y4", "P3Y5", "P3Y6"],
            "P4": ["P4X1", "P4X2", "P4X3", "P4X4", "P4X5", "P4X6", "P4Y1", "P4Y2", "P4Y3", "P4Y4", "P4Y5", "P4Y6"],
            "P5": ["P5X1", "P5X2", "P5X3", "P5X4", "P5X5", "P5X6", "P5Y1", "P5Y2", "P5Y3", "P5Y4", "P5Y5", "P5Y6"],
            "P6": ["P6X1", "P6X2", "P6X3", "P6X4", "P6X5", "P6X6", "P6Y1", "P6Y2", "P6Y3", "P6Y4", "P6Y5", "P6Y6"],
            "P7": ["P7X1", "P7X2", "P7X3", "P7X4", "P7X5", "P7X6", "P7Y1", "P7Y2", "P7Y3", "P7Y4", "P7Y5", "P7Y6"]
        };

        pasilloSelect.addEventListener('change', function () {
            const pasilloSeleccionado = pasilloSelect.value;
            posicionSelect.innerHTML = '<option value="">Seleccione una posición</option>';

            if (pasilloSeleccionado && posicionesPorPasillo[pasilloSeleccionado]) {
                posicionesPorPasillo[pasilloSeleccionado].forEach(posicion => {
                    const option = document.createElement('option');
                    option.value = posicion;
                    option.textContent = posicion;
                    posicionSelect.appendChild(option);
                });
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Verificar si el usuario es separador y ocultar los botones después de agregar un producto
        let rolesUsuario = <?php echo json_encode($rolesUsuario, 15, 512) ?>;
        if (rolesUsuario.includes(12)) { // Asumiendo que 12 es el rol de separador
            let form = document.querySelector('form[action="<?php echo e(route('reabastecimiento.store')); ?>"]');
            form.addEventListener('submit', function () {
                // Espera un poco antes de ocultar para que el mensaje de éxito se muestre
                setTimeout(function () {
                    document.querySelectorAll('button.btn-success').forEach(button => {
                        button.style.display = 'none';
                    });
                }, 500);
            });
        }
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/reabastecimiento/indexConsultaReabastecimiento.blade.php ENDPATH**/ ?>