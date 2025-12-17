<!Crear formulario (ccsfr) colocar fecha inicial(date), fecha final(date), nit (int)
//Formulario va a pedir una ruta de consulta (Llevar a la ruta que lleva al controller consulta ya creada)>


 

 <?php $__env->startSection('content'); ?>



  <form class="form-horizontal" role="form" method="GET" action="<?php echo e(url('movimientoInventario')); ?>" enctype="multipart/form-data">
        <?php echo e(csrf_field()); ?>  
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
    <input type="submit" id="enviar_datos" name="enviar_datos">
  
 </ul>
</form>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Informe devoluciones'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/general/indexConsultaJulian.blade.php ENDPATH**/ ?>