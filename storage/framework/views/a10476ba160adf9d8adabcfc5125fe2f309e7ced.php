 

 <?php $__env->startSection('content'); ?>
<?php echo csrf_field(); ?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Roles y permisos</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>">Inicio</a></li>
          <li class="breadcrumb-item active">Roles y permisos</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <div class="card card-success">
    <div class="card-header">
      <h3 class="card-title">Formulario de roles</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
    	<div class="row">
      		  <div class="col-lg-12">
          		<label>Roles</label>
          		<select onchange="cargarPermisos();" class="form-control" id="selectRoles">
          			<option value="0">SELECCIONA UN ROL</option>
          			<?php $__currentLoopData = $arrayRetorno['listaRoles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          			<option value="<?php echo e($value->id); ?>"><?php echo e($value->descripcionRol); ?></option>
          			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          		</select>
          	</div>
             <div class="col-lg-12">
              <label>Tipo de aplicación</label>
              <select onchange="cargarPermisos();" class="form-control" id="selectTipoAplicacion">
                <option value="0">SELECCIONA UNA APLICACIÓN</option>
                <?php $__currentLoopData = $arrayRetorno['listaTipoAplicacion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value->id); ?>"><?php echo e($value->descripcionAplicacion); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
      	</div>
    </div>
    <div class="card-footer">
      
    </div>
  </div>
   <div class="card">
    <div class="card-header">
      <h3 class="card-title">Listado de rutas</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
    	<div class="row" >
    		<div id="contenedorTabla" class="col-12">
    			
    		</div>
    	</div>
    </div>
   </div>
</section>
<script type="text/javascript">
	function guardarRutaRoles(){
  
		var idRol = document.getElementById('selectRoles').value;
	  var idTipoAplicacion = document.getElementById('selectTipoAplicacion').value;
		if(idRol == null || idRol == "0"){
        presentarMensaje('error','Error','Selecciona un rol');
    }else if(idTipoAplicacion == null || idTipoAplicacion == "0"){
        presentarMensaje('error','Error','Selecciona un tipo aplicación');
    }else{
				var descripcionRol = $("#selectRoles option:selected" ).text();
        var descripcionTipoAplicacion = $("#selectTipoAplicacion option:selected" ).text();
				Swal.fire({
				  title: 'Estás segur@ de modificar el rol: '+descripcionRol+' en la aplicación '+descripcionTipoAplicacion+'?',
				 // text: "No podrás revertir esto!",
				  icon: 'warning',
				  showCancelButton: true,
				  confirmButtonColor: '#3085d6',
				  cancelButtonColor: '#d33',
				  confirmButtonText: 'Si, deseo modificar!',
				  cancelButtonText: 'Cancelar'
				}).then((result) => {
				  if (result.isConfirmed) {
				    var _token = document.getElementsByName('_token')[0].value;
		            var data = {
		            	tipoPeticion:2,
		            	idRol:idRol,
                  idTipoAplicacion:idTipoAplicacion,
		            	arrayRutasGuardar:arrayRutasGuardar,
			            _token:_token
		            };
		            $.ajax({
		                url : '<?php echo e(url("roles")); ?>',
		                type: 'post',
		                dataType: 'JSON',
		                data:data,
		                beforeSend: function(){
		                    $("#btnGuardarRutaRol").button('loading');
		                },
		                uploadProgress: function(event,position,total,percentComplete){

		                },
		                success: function(data){  
		                  console.log(data);
		                    if(data.validar==true){
		                        presentarMensaje('success','Correcto',data.mensaje);

		                    }else{
		                        presentarMensaje('error','Error',data.mensaje);
		                    }
		                     $("#btnGuardarRutaRol").button('reset');
		                },
		                complete: function(){

		                },
		                error: function(xhr, textStatus, errorThrown) {
		                    $("#btnGuardarRutaRol").button('reset');
		                    presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
		                }
		            }); 
				    
				  }
				});
			
		}
	}
	var arrayRutasGuardar = [];
  function seleccionarRuta(){
    var checkboxes = document.getElementsByName('rutas[]');

    arrayRutasGuardar = [];
    checkboxes.forEach(res=>{
      if(res.checked == true){
        arrayRutasGuardar.push(res.value);
      }
    });
    
    console.log(arrayRutasGuardar);
  }


	function cargando(contenedor){
        $("#"+contenedor).html('<div style="justify-items: center;align-items:center;display: grid;"><div class="custom-loader"></div></div>')
   	}

   	function cargarPermisos(){
   
		  var idRol = document.getElementById('selectRoles').value;
      var idTipoAplicacion = document.getElementById('selectTipoAplicacion').value;
      
        if(idRol == null || idRol == "0"){
           $('#contenedorTabla').html('');
           //  presentarMensaje('error','Error','Selecciona un rol');
        }else if(idTipoAplicacion == null || idTipoAplicacion == "0"){
           $('#contenedorTabla').html('');
           //  presentarMensaje('error','Error','Selecciona un tipo aplicación');
        }else{
          //  var _token = document.getElementsByName('_token')[0].value;
           /* var data = {
            	tipoPeticion:2,
	            nombreBodega:nombreBodega,
                numeroBodega:numeroBodega,
	            filas:filas,
	            columnas:columnas,
	            _token:_token
            };*/
            $.ajax({
                url : '<?php echo e(url("roles")); ?>/'+idRol,
                type: 'get',
                dataType: 'JSON',
                //data:data,
                beforeSend: function(){
                	cargando('contenedorTabla');
                 
                },
                uploadProgress: function(event,position,total,percentComplete){

                },
                success: function(data){  
                  console.log(data);
                    if(data.validar==true){
                    	var checkBoxes = '';
                      var listaRutaRol = data.arrayRutaRol.filter(x=>x.idTipoAplicacion.toString() === idTipoAplicacion);
                    	listaRutaRol.forEach(res=>{
                    		var checked = '';
                    		if(res.validarRutaAsignada == true){
                    			checked = 'checked';
                    		}
                    		if(res.identificadorAplicacion == 1 && res.identificadorRol == 1 && (res.identificadorRuta == 1 || res.identificadorRuta == 2)){
                    			checkBoxes = checkBoxes + '<div class="form-group"><input disabled="" '+checked+' type="checkbox" id="ruta'+res.idRuta+'" value="'+res.idRuta+'" />'+
                        	'<label title="'+res.descripcionRuta+'" style="cursor:pointer;" for="ruta'+res.idRuta+'">'+res.descripcionRuta+'</label></div>';
                    		}else{
                    			checkBoxes = checkBoxes + '<div class="form-group"><input '+checked+' onchange="seleccionarRuta();" style="cursor:pointer;" type="checkbox" id="ruta'+res.idRuta+'" name="rutas[]" value="'+res.idRuta+'" />'+
                        	'<label title="'+res.descripcionRuta+'" style="cursor:pointer;" for="ruta'+res.idRuta+'">'+res.descripcionRuta+'</label></div>';
                    		}
                    		
                    	});
                    	var tabla = '';
                    	if(checkBoxes != ''){
                    		tabla = checkBoxes+'<div class="form-group">'+
                    			'<button data-loading-text="Guardando..." id="btnGuardarRutaRol" onclick="guardarRutaRoles();" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Guardar</button>'+

                    		'</div>';
                    	}
                        $('#contenedorTabla').html(tabla);
                    }else{
                    	 $('#contenedorTabla').html('');
                        presentarMensaje('error','Error',data.mensaje);
                    }
                     
                },
                complete: function(){

                },
                error: function(xhr, textStatus, errorThrown) {
                    $('#contenedorTabla').html('');
                    presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
                }
            }); 
        }
	}


	function presentarMensaje(tipo,titulo,mensaje){
		Swal.fire(
		  titulo,
		  mensaje,
		  tipo
		);
 
	}
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('titulo','Duna | Roles'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/web/roles/roles.blade.php ENDPATH**/ ?>