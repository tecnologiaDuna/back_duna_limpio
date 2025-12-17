<style>
    .eliminar-container {
        margin-top: auto;
        margin-bottom: auto;
    }
    .eliminar-articulo {
        margin-right: 10px;
    }
    
</style>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header text-center font-weight-bold">Crear Devolución</div>

                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('guardar-devolucion')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <!-- NIT -->
                        <div class="form-row mb-0"> <!-- Espaciado entre filas -->
                            <div class="col-md-2 text-left"> <!-- Tamaño de columnas -->
                                <label class="col-form-label">NIT Cliente:</label>
                            </div>
                        </div>
                        <div class="form-row mb-3"> <!-- Espaciado entre filas -->
                            <div class="col-md-1 text-left"> <!-- Tamaño de columnas -->
                                <input type="text" name="nit" class="form-control" id="nit" required>
                            </div>
                        </div>

                        <!-- Títulos -->
                        <div class="form-row mb-1"> <!-- Espaciado entre filas -->
                            <div class="col-md-1 text-center"> <!-- Tamaño de columnas -->
                                <label class="col-form-label">Artículo</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Cantidad max. por factura</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Factura</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Precio</label>
                            </div>
                            <div class="col-md-1 text-center" style="display: none;">
                                <label class="col-form-label">Zona</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Lista de Precio</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Condición de Pago</label>
                            </div>
                            <div class="col-md-2 text-center">
                                <label class="col-form-label">Motivo</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Estado Producto</label>
                            </div>
                            <div class="col-md-1 text-center">
                                <label class="col-form-label">Foto</label>
                            </div>
                        </div>
                        
                        <!-- Campos para cada artículo -->
                        <div id="articulos-container">
                            <div class="articulo mb-3">
                                <div class="form-row">
                                    <div class="col-md-1">
                                        <input type="text" name="articulo[]" class="form-control" required>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="number" name="cantidad[]" class="form-control cantidad" step="1" min="0" data-original-value="0" required>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="text" name="factura[]" class="form-control factura" required>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="number" name="precio[]" class="form-control precio" step="0.01" required>
                                    </div>
                                    <div class="col-md-1" style="display: none;">
                                        <input type="text" name="zona[]" class="form-control zona" required>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="text" name="lista_precio[]" class="form-control lista_precio" id="lista_precio">
                                    </div>
                                    <div class="col-md-1">
                                        <input type="text" name="condicion_pago[]" class="form-control condicion_pago" id="condicion_pago">
                                    </div>
                                    <div class="col-md-2">
                                        <select name="motivo[]" class="form-control" required>
                                            <option value="">Seleccione un motivo</option>
                                            <?php $__currentLoopData = $motivos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $var_oanom => $motivo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($var_oanom); ?>"><?php echo e($motivo); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-md-1">
                                        <select name="estado_producto[]" class="form-control" required>
                                            <option value="">Seleccione opción</option>
                                            <option value="bueno">BUENO</option>
                                            <option value="malo">MALO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="file" name="foto[]" class="form-control-file">
                                    </div>
                                    <div class="col-md-1 eliminar-container"> <!-- Agregar d-none al final del class para ocultar en la primera fila -->
                                        <button type="button" class="btn btn-danger btn-sm eliminar-articulo">Eliminar línea</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <!-- Campo de notas adicionales -->
                        <div class="form-row mb-1 text-left">
                            <div class="col-md-2">
                                <label class="col-form-label">Notas adicionales:</label>
                            </div>
                        </div>
                        <div class="form-row mb-3 text-left">
                            <div class="col-md-3 text-left">
                                <textarea name="notas" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="form-group row justify-content-end mt-4">
                            <div class="col-md-12 text-right">
                                <!-- Botón de Consultar -->
                                <button type="button" id="consultar-articulo" class="btn btn-danger mr-2">Consultar</button>

                                <!-- Botón para agregar más artículos -->
                                <button id="agregar-articulo" type="button" class="btn btn-success">Agregar Artículo</button>

                                <!-- Botón para guardar -->
                                <button type="submit" name="accion" value="guardar_correo" class="btn btn-primary">Registrar devolución</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal de factura no encontrada -->
<div class="modal" id="facturaNoEncontradaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Factura no encontrada</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>No se encontró factura asociada a este artículo.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
        // Variable para almacenar el índice de la última factura mostrada para cada artículo
        var articulosConsultados = new Set();

        document.getElementById('consultar-articulo').addEventListener('click', function() {
            var nit = document.getElementById('nit').value;
            var articuloInputs = document.getElementsByName('articulo[]');

            articuloInputs.forEach(function(articuloInput) {
                var articulo = articuloInput.value;

                if (articulo.trim() !== '' && !articulosConsultados.has(articulo)) {
                    $.ajax({
                        url: '<?php echo e(route('consultar-articulo')); ?>',
                        method: 'GET',
                        data: {
                            nit: nit,
                            articulo: articulo
                        },
                        success: function(response) {
                            // Marcar el artículo como consultado
                            articulosConsultados.add(articulo);

                            // Verificar si hay respuesta y si hay un campo de factura en la respuesta
                            if (response.length > 0) {
                                // Actualizar los campos de la línea actual con los resultados
                                var parentArticulo = $(articuloInput).closest('.articulo');
                                parentArticulo.find('.cantidad').val(response[0].cantidad).data('original-value', response[0].cantidad);
                                parentArticulo.find('.factura').val(response[0].factura);
                                parentArticulo.find('.precio').val(response[0].precio);
                                parentArticulo.find('.zona').val(response[0].zona);
                                parentArticulo.find('.lista_precio').val(response[0].lista_de_precio);
                                parentArticulo.find('.condicion_pago').val(response[0].condicion_de_pago);

                                // Verificar la fecha de la factura
                                var fechaFactura = new Date(response[0].fecha_factura);
                                var fechaLimite = new Date();
                                fechaLimite.setFullYear(fechaLimite.getFullYear() - 1); // Restar un año a la fecha actual

                                if (fechaFactura < fechaLimite) {
                                    // Mostrar el modal si la factura es mayor a un año
                                    $('#facturaVencidaModal').modal('show');
                                }

                                // Clonar la línea actual para mostrar los resultados adicionales si hay más de un resultado
                                for (var i = 1; i < response.length; i++) {
                                var cantidad = response[i].cantidad;
                                var factura = response[i].factura;
                                var precio = response[i].precio;
                                var zona = response[i].zona;
                                var lista_precio = response[i].lista_de_precio;
                                var condicion_pago = response[i].condicion_de_pago;

                                // Actualizar los campos de la línea actual con los resultados
                                var nuevaLinea = $(articuloInput).closest('.articulo').clone();
                                nuevaLinea.find('.eliminar-container').removeClass('d-none');
                                nuevaLinea.find('.cantidad').val(cantidad).data('original-value', cantidad);
                                nuevaLinea.find('.factura').val(factura);
                                nuevaLinea.find('.precio').val(precio);
                                nuevaLinea.find('.zona').val(zona);
                                nuevaLinea.find('.lista_precio').val(lista_precio);
                                nuevaLinea.find('.condicion_pago').val(condicion_pago);
                                nuevaLinea.appendTo('#articulos-container');
                            }
                            } else {
                                // Mostrar un mensaje o tomar otra acción si no se encontró la factura
                                console.error('No se encontró la factura para el artículo ' + articulo);
                                $('#facturaNoEncontradaModal').modal('show');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                }
            });
        });

    // Script para eliminar el artículo
    $(document).on('click', '.eliminar-articulo', function() {
        $(this).closest('.articulo').remove();
    });

    // Script para agregar más artículos dinámicamente
    document.getElementById('agregar-articulo').addEventListener('click', function() {
        var articulo = document.querySelector('.articulo').cloneNode(true);
        articulo.querySelectorAll('input[type="text"]').forEach(function(input) {
            input.value = '';
        });
        articulo.querySelectorAll('input[type="number"]').forEach(function(input) {
            input.value = '';
        });
        articulo.querySelector('select').selectedIndex = 0;
        // Mostrar el botón de eliminar en las filas adicionales
        articulo.querySelector('.eliminar-container').classList.remove('d-none');
        document.getElementById('articulos-container').appendChild(articulo);
    });

    // Script para bloquear el aumento de la cantidad
    $('#articulos-container').on('input', '.cantidad', function() {
        var originalValue = $(this).data('original-value');
        var currentValue = parseFloat($(this).val());
        
        if (currentValue > originalValue) {
            $(this).val(originalValue);
        }
    });


    //DESHABILITADOS POR EL MOMENTO
    // // Script para guardar el motivo
    // $(document).on('click', '.guardar-motivo', function() {
    //     var row = $(this).closest('.form-row');
    //     row.find('input, select, textarea').prop('disabled', true);
    //     $(this).addClass('d-none');
    //     row.find('.editar-motivo').removeClass('d-none');
    // });

    // // Script para editar el motivo
    // $(document).on('click', '.editar-motivo', function() {
    //     var row = $(this).closest('.form-row');
    //     row.find('input, select, textarea').prop('disabled', false);
    //     $(this).addClass('d-none');
    //     row.find('.guardar-motivo').removeClass('d-none');
    // });
    
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/devolucion/crear.blade.php ENDPATH**/ ?>