<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Importar Devoluciones</div>

                <div class="card-body">
                    <?php if($errors->any()): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($error); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>

                    <!-- Formulario para cargar el archivo Excel -->
                    <form action="<?php echo e(route('import')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="file">Seleccionar archivo:</label>
                            <input type="file" name="file" id="file" class="form-control-file" required>
                        </div>
                        <button class="btn btn-primary" type="submit">Cargar Archivo</button>
                    </form>

                    <?php if(isset($data)): ?>
                    <hr>
                    <h2>Datos del archivo Excel:</h2>
                    <!-- Formulario para guardar los datos en la base de datos -->
                    <form action="<?php echo e(route('store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Número de Devolución</th>
                                    <th>NIT</th>
                                    <th>Razón Social</th>
                                    <th>Ciudad</th>
                                    <th>Dirección</th>
                                    <th>Artículo</th>
                                    <th>Nombre del Artículo</th>
                                    <th>Cantidad</th>
                                    <th>Factura</th>
                                    <th>Precio</th>
                                    <th>Zona</th>
                                    <th>Lista de Precio</th>
                                    <th>Condición de Pago</th>
                                    <th>Motivo</th>
                                    <th>Estado del Producto</th>
                                    <th>Total</th>
                                    <th>Notas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <?php echo e($row['id']); ?>

                                        <input type="hidden" name="id[]" value="<?php echo e($row['id']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['numero_devolucion']); ?>

                                        <input type="hidden" name="numero_devolucion[]" value="<?php echo e($row['numero_devolucion']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['nit']); ?>

                                        <input type="hidden" name="nit[]" value="<?php echo e($row['nit']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['razon_social']); ?>

                                        <input type="hidden" name="razon_social[]" value="<?php echo e($row['razon_social']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['ciudad']); ?>

                                        <input type="hidden" name="ciudad[]" value="<?php echo e($row['ciudad']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['direccion']); ?>

                                        <input type="hidden" name="direccion[]" value="<?php echo e($row['direccion']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['articulo']); ?>

                                        <input type="hidden" name="articulo[]" value="<?php echo e($row['articulo']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['nombre_articulo']); ?>

                                        <input type="hidden" name="nombre_articulo[]" value="<?php echo e($row['nombre_articulo']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['cantidad']); ?>

                                        <input type="hidden" name="cantidad[]" value="<?php echo e($row['cantidad']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['facturaww']); ?>

                                        <input type="hidden" name="factura[]" value="<?php echo e($row['factura']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['precio']); ?>

                                        <input type="hidden" name="precio[]" value="<?php echo e($row['precio']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['zona']); ?>

                                        <input type="hidden" name="zona[]" value="<?php echo e($row['zona']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['lista_precio']); ?>

                                        <input type="hidden" name="lista_precio[]" value="<?php echo e($row['lista_precio']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['condicion_pago']); ?>

                                        <input type="hidden" name="condicion_pago[]" value="<?php echo e($row['condicion_pago']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['motivo']); ?>

                                        <input type="hidden" name="motivo[]" value="<?php echo e($row['motivo']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['estado_producto']); ?>

                                        <input type="hidden" name="estado_producto[]" value="<?php echo e($row['estado_producto']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['total']); ?>

                                        <input type="hidden" name="total[]" value="<?php echo e($row['total']); ?>">
                                    </td>
                                    <td>
                                        <?php echo e($row['notas']); ?>

                                        <input type="hidden" name="notas[]" value="<?php echo e($row['notas']); ?>">
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <button class="btn btn-success" type="submit">Guardar en la Base de Datos</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/devolucion/upload.blade.php ENDPATH**/ ?>