<?php $__env->startSection('content'); ?>

<?php if(!empty($resultado)): ?>
<h2>RESULTADO PARA LA FACTURA FEE <?php echo e($resultado[0]->numero_factura); ?></h2>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: auto;
        text-align: center;
        border: 5px solid #ddd;
    }
    th {
        background-color: #f2f2f2;
    }
    td.nit-cliente {
        white-space: nowrap; /* Evita el salto de línea */
    }
</style>
<table>
    <thead>
        <tr>
            <th>Tipo Factura</th>
            <th>Número Factura</th>
            <th>NIT Cliente</th>
            <th>Nombre Cliente</th>
            <th>Razón social</th>
            <th>Dirección</th>
            <th>Dirección 2</th>
            <th>Ciudad</th>
            <th>Departamento</th>
            <th>E-MAIL</th>
            <th>Teléfono</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $resultado; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e('FEE'); ?></td>
            <td><?php echo e($fila->numero_factura); ?></td>
            <td class="nit-cliente">
                <?php echo e(substr($fila->nit_cliente, 0, 14) . '-' . $fila->digito_verificacion); ?>

            </td>
            <td><?php echo e($fila->nombre_cliente); ?></td>
            <td><?php echo e($fila->razon_social); ?></td>
            <td><?php echo e($fila->direccion); ?></td>
            <td><?php echo e($fila->direccion_2 ? $fila->direccion_2 : 'SIN DATOS'); ?></td>
            <td><?php echo e($fila->ciudad); ?></td>
            <td><?php echo e($fila->departamento ?? 'SIN DATOS'); ?></td>
            <td><?php echo e($fila->email); ?></td>
            <td><?php echo e($fila->telefono); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php else: ?>
    <p>No se encontraron resultados para el número de factura proporcionado.</p>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Consulta Factura Cliente'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/ivan/consultaFacturaCliente.blade.php ENDPATH**/ ?>