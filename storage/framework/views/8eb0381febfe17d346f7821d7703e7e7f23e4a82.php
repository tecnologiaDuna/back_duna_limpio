<?php $__env->startSection('content'); ?>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f7fc;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 20px;
    }

    form div {
        display: flex;
        align-items: center;
    }

    form label {
        margin-right: 10px;
        font-weight: bold;
        font-size: 14px;
    }

    form input[type="date"] {
        padding: 8px;
        margin-right: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    form button {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    form button:hover {
        background-color: #218838;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    th {
        background-color: #f2f2f2;
        color: #333;
        font-weight: bold;
    }

    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }

    .no-results {
        text-align: center;
        font-size: 18px;
        color: #999;
    }
</style>

<div class="container">
    <form action="<?php echo e(route('exportar.articulo')); ?>" method="GET">
        <input type="hidden" name="numero_doc" value="<?php echo e($resultado[0]->articulo); ?>">
        <div>
            <label for="fecha_inicio">Fecha Inicio:</label>
            <input type="date" name="fecha_inicio" value="<?php echo e(request('fecha_inicio')); ?>">
        </div>
        <div>
            <label for="fecha_fin">Fecha Fin:</label>
            <input type="date" name="fecha_fin" value="<?php echo e(request('fecha_fin')); ?>">
        </div>
        <div>
            <button type="submit" class="btn btn-success">Exportar a Excel</button>
        </div>
    </form>

    <?php if(!empty($resultado)): ?>
        <h2>RESULTADO PARA EL ARTÍCULO <?php echo e($resultado[0]->articulo); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Secuencia</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Artículo</th>
                    <th>Nombre Artículo</th>
                    <th>Bodega 1</th>
                    <th>Bodega 2</th>
                    <th>Lote</th>
                    <th>Cantidad</th>
                    <th>Valor Venta</th>
                    <th>Entradas</th>
                    <th>Salidas</th>
                    <th>Zona</th>
                    <th>NIT</th>
                    <th>Nombre</th>
                    <th>Costo Promedio</th>
                    <th>Costo Unitario</th>
                    <th>Costo Total</th>
                    <th>Nombre Tipo</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $resultado; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($fila->numero); ?></td>
                        <td><?php echo e($fila->seq); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($fila->fecha)->format('Y/m/d')); ?></td>
                        <td><?php echo e($fila->tipo); ?></td>
                        <td><?php echo e($fila->articulo); ?></td>
                        <td><?php echo e($fila->nombre_articulo); ?></td>
                        <td><?php echo e($fila->bodega1); ?></td>
                        <td><?php echo e($fila->bodega2); ?></td>
                        <td><?php echo e($fila->lote); ?></td>
                        <td><?php echo e($fila->cantidad); ?></td>
                        <td>$<?php echo e($fila->vr_venta); ?></td>
                        <td><?php echo e($fila->entradas); ?></td>
                        <td><?php echo e($fila->salidas); ?></td>
                        <td><?php echo e($fila->zona); ?></td>
                        <td><?php echo e($fila->nit); ?></td>
                        <td><?php echo e($fila->nombre); ?></td>
                        <td><?php echo e($fila->mv2_vr_costo_pr); ?></td>
                        <td><?php echo e($fila->mv2_vr_costou_db); ?></td>
                        <td><?php echo e($fila->mv2_vr_costot_db); ?></td> 
                        <td><?php echo e($fila->nombre_tipo); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-results">No se encontraron resultados para el artículo proporcionado.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/jhonh/consultaArticulo.blade.php ENDPATH**/ ?>