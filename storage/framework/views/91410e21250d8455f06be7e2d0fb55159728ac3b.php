

<?php $__env->startSection('content'); ?>

<?php if(isset($mensaje)): ?>
<div class="alert alert-success"><?php echo e($mensaje); ?></div>
<?php endif; ?>

<form class="form-horizontal" role="form" method="POST" action="<?php echo e(route('indexUpdateEstadoPedido')); ?>">
    <?php echo csrf_field(); ?>
    <ul>
      <label for="doc">NÚMERO PDC:</label>&nbsp;&nbsp;&nbsp;
      <input type="text" id="numero_doc" name="numero_doc" required>
      <br><br>
      <label for="submit"></b></label>
      <button type="submit" id="enviar_datos" name="enviar_datos" class="btn btn-primary">Actualizar estado</button>
    </ul>
</form>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Actualización estado pedido'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/indexUpdateEstadoPedido.blade.php ENDPATH**/ ?>