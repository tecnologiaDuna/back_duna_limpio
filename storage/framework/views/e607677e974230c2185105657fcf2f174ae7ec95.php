 

 <?php $__env->startSection('content'); ?>
<?php echo csrf_field(); ?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Inicio</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>">Inicio</a></li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
    <div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>

    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-4">
                
            </div>
            <div class="col-lg-4">
                <img src="https://dunasas.com/Imagenes/Sistema/somos1.png" class="h-16 w-auto text-gray-800 sm:h-20">
            </div>
            <div class="col-lg-4">

            </div>
        </div>
    </div>
    </div>
</section>
<div class="antialiased">
<div class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center sm:pt-0">
            <?php if(Route::has('login')): ?>
                <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/admin')); ?>" class="text-sm text-gray-600 underline">Inicio</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-600 underline">Ingresar</a>

                        <?php if(Route::has('register')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="ml-4 text-sm text-gray-600 underline">Registrarse</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            </div>
        </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Inicio'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/web/inicio.blade.php ENDPATH**/ ?>