

<?php $__env->startSection('content'); ?>
<form method="GET" action="<?php echo e(url('resultadoImportaciones')); ?>">
    <ul>
        <li>
            <label>Artículo:</label>
            <input
                type="text"
                name="articulo"
                placeholder="AZ0270"
                required
                style="text-transform: uppercase"
            >
        </li>
        <br>
        <input type="submit" value="Consultar">
    </ul>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Consulta Importaciones por Artículo'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/importaciones/indexConsultaImportaciones.blade.php ENDPATH**/ ?>