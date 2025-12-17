 

 <?php $__env->startSection('content'); ?>



  <form class="form-horizontal" role="form" method="GET" action="<?php echo e(url('consultaInfoClientes')); ?>" enctype="multipart/form-data">
        <?php echo e(csrf_field()); ?>  
 <ul>
  <li>
    <label for="doc">Número de Documento / NIT:</label>&nbsp&nbsp&nbsp
    <input type="text" id="numero_doc" name="numero_doc" required>
  </li>
  
      
    <label for="submit"></b></label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
    <input type="submit" id="enviar_datos" name="enviar_datos">
  
 </ul>
</form>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Informe Informacion Clientes'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/indexConsultaClientes.blade.php ENDPATH**/ ?>