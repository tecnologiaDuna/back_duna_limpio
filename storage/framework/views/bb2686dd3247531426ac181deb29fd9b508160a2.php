<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Duna | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo e(asset('vendor/fontawesome-free/css/all.min.css')); ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('vendor/adminlte/dist/css/adminlte.min.css')); ?>">
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a  style="cursor:pointer;">
        <img style="width: 100%;" src="https://duna.singleclick.co/Imagenes/Sistema/somos1.png">
      </a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Iniciar sesión</p>
        <div id="mensaje"></div>
        <?php echo csrf_field(); ?>
     
        <div class="input-group mb-3">
          <select class="form-control" id="selectRol" name="selectRol">
            <option value="0">SELECCIONA UN ROL</option>
            <?php $__currentLoopData = $listaRolUsuario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <option value="<?php echo e($value->idRolUsuario); ?>"><?php echo e($value->descripcionRol); ?></option>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-users"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
              <button onclick="loginRol();" type="button" id="btnLoginRol" data-loading-text="Login..." class="btn btn-primary btn-block">LogIn</button>
          </div>
        </div>
        <br>
        <div class="row">
          <div class="col-12">
             <a  type="button" id="btnCerrarSesion" style="cursor: pointer;" href="<?php echo e(url('cerrarsesion')); ?>" data-loading-text="Cerrando..." class="btn btn-danger btn-block">Cancelar</a>
          </div>
        </div>
      </div>
    </div>
  </div>


<script>

    function loginRol(){
        var idRolUsuario = document.getElementById('selectRol').value;
        if(idRolUsuario == null || idRolUsuario == "" || idRolUsuario == "0"){
            $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h6><i class="icon fas fa-ban"></i>Error!!</h6>Selecciona un rol</div>');
        }else{
            var _token = document.getElementsByName('_token')[0].value;
            var data = {
              idRolUsuario:idRolUsuario,
              _token:_token
            };
            $.ajax({
                url : '<?php echo e(url("loginrol")); ?>',
                type: 'post',
                dataType: 'JSON',
                data:data,
                beforeSend: function(){
                    $("#mensaje").html('');
                    $("#btnLoginRol").button('loading');
                },
                uploadProgress: function(event,position,total,percentComplete){

                },
                success: function(data){  
                  console.log(data);
                    if(data.validar==true){
                        $("#mensaje").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="fas fa-sync-alt"></i>Redireccionando....</h5>'+data.mensaje+'</div>');
                          window.location.href = '<?php echo e(url("inicio")); ?>';
                    }else{
                        $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="icon fas fa-ban"></i>Error!!</h5>'+data.mensaje+'</div>');

                        $("#btnLoginRol").button('reset');
                    }
                        
                },
                complete: function(){

                },
                error: function(xhr, textStatus, errorThrown) {
                    $("#btnLoginRol").button('reset');
                    $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="icon fas fa-ban"></i>Error!!</h5>'+xhr.status+': '+xhr.statusText+'</div>');

                }
            }); 
        }
    }

        
    

</script>


<script src="<?php echo e(asset('vendor/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/adminlte/dist/js/adminlte.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/browser.min.js')); ?>"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/login/loginrol.blade.php ENDPATH**/ ?>