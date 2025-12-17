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
      <img style="width: 100%;" src="https://dunasas.com/Imagenes/Sistema/somos1.png">
    </a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">

      <p class="login-box-msg">Iniciar sesión</p>
      <div id="mensaje"></div>
        <?php echo csrf_field(); ?>
     
        <div class="input-group mb-3">
          <input value="" type="email" id="usuario" class="form-control" placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input value="" type="password" id="clave" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            </div>
          </div>
          <div class="col-12">
            <button onclick="login();" type="button" id="btnLogin" data-loading-text="Login..." class="btn btn-primary btn-block">LogIn</button>
          </div>
        </div>
     
    </div>
  </div>
</div>

<script>

    function login(){
      console.log(bowser.name, bowser.version);
        var usuario = document.getElementById('usuario').value;
        var clave = document.getElementById('clave').value;
        if(usuario == null || usuario == ""){
            $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h6><i class="icon fas fa-ban"></i>Error!!</h6>Ingrese el usuario</div>');
        }else if(clave == null || clave == ""){
            $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="icon fas fa-ban"></i>Error!!</h5>Ingrese la clave</div>');
        }else{
            var _token = document.getElementsByName('_token')[0].value;
            var data = {
              bowserName:bowser.name,
              bowserVersion:bowser.version,
              usuario:usuario,
              clave:clave,
              _token:_token
            };
            $.ajax({
                url : '<?php echo e(url("login")); ?>',
                type: 'post',
                dataType: 'JSON',
                data:data,
                beforeSend: function(){
                    $("#mensaje").html('');
                    $("#btnLogin").button('loading');
                },
                uploadProgress: function(event,position,total,percentComplete){

                },
                success: function(data){  
                  console.log(data);
                    if(data.validar==true){
                        $("#mensaje").html('<div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="fas fa-sync-alt"></i></h5>'+data.mensaje+'</div>');
                          window.location.href = '<?php echo e(url("loginrol")); ?>';
                    }else{
                        $("#mensaje").html('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><h5><i class="icon fas fa-ban"></i>Error!!</h5>'+data.mensaje+'</div>');

                        $("#btnLogin").button('reset');
                    }
                        
                },
                complete: function(){

                },
                error: function(xhr, textStatus, errorThrown) {
                    $("#btnLogin").button('reset');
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
</html><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/login/login.blade.php ENDPATH**/ ?>