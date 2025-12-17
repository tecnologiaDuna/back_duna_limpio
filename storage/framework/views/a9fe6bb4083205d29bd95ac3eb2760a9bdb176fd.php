<?php $__env->startSection('content'); ?>
<style>
    .form-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        margin: 20px auto;
    }

    .form-container h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    .form-container ul {
        list-style: none;
        padding: 0;
    }

    .form-container li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .form-container label {
        width: 150px;
        font-weight: bold;
        margin-right: 15px;
        text-align: right;
    }

    .form-container input[type="text"],
    .form-container input[type="date"],
    .form-container input[type="submit"] {
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 100%;
    }

    .form-container input[type="submit"] {
        background-color: #28a745;
        color: white;
        cursor: pointer;
        font-size: 16px;
        border: none;
    }

    .form-container input[type="submit"]:hover {
        background-color: #218838;
    }
</style>

<div class="form-container">
    <h2>Consulta Artículo</h2>
    <form class="form-horizontal" role="form" method="GET" action="<?php echo e(url('consultaArticulo')); ?>" enctype="multipart/form-data">
        <?php echo e(csrf_field()); ?>  
        <ul>
            <li>
                <label for="doc">Número de artículo:</label>
                <input type="text" id="numero_doc" name="numero_doc" required>
            </li>
            <li>
                <label for="fecha_inicio">Fecha inicio (Opcional):</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio">
            </li>
            <li>
                <label for="fecha_fin">Fecha fin (Opcional):</label>
                <input type="date" id="fecha_fin" name="fecha_fin">
            </li>
            <li>
                <input type="submit" id="enviar_datos" name="enviar_datos" value="Consultar">
            </li>
        </ul>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Consulta Histórico Artículos'); ?>

<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/jhonh/indexConsultaArticulo.blade.php ENDPATH**/ ?>