

<?php $__env->startSection('content'); ?>

<?php if(isset($mensaje)): ?>
<div class="alert alert-success"><?php echo e($mensaje); ?></div>
<?php endif; ?>

<form class="form-horizontal" role="form" method="GET" action="<?php echo e(route('verLista4')); ?>">
  <?php echo csrf_field(); ?>
  <ul>
    <li>
      <label for="fecha">Fecha inicial:</label>&nbsp;&nbsp;&nbsp;
      <input type="date" id="fecha_inicial" name="fecha_inicial" value="" required>
    </li>
    <li>
      <label for="fecha">Fecha final:</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="date" id="fecha_final" name="fecha_final" value="" required>
    </li><br />
        
      <label for="submit"></b></label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
      <input type="submit" id="enviar_datos" name="enviar_datos" value="Consultar" style="background-color: blue; color: white;">
    </ul>
</form>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Informe inventario productos'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/indexConsultaCartera.blade.php ENDPATH**/ ?>