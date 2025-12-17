 

 <?php $__env->startSection('content'); ?>
<?php echo csrf_field(); ?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Bodegas</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>">Inicio</a></li>
          <li class="breadcrumb-item active">Bodegas</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <div class="card card-success">
    <div class="card-header">
      <h3 class="card-title">Formulario bodegas</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
    	<div class="row">
      		  <div class="col-lg-4">
          		<label>Nombre de la bodega</label>
          		<input id="nombreBodega" class="form-control form-control-sm" type="text" placeholder="Ej: Bodega 1">
          	</div>
            <div class="col-lg-2">
              <label>Número</label>
              <input id="numeroBodega" class="form-control form-control-sm" type="number" placeholder="Ej: 15">
            </div>
          	<div class="col-lg-3">
          		<label>Filas</label>
          		<input id="filas" class="form-control form-control-sm" type="number" placeholder="Ej: 18">
          	</div>
          	<div class="col-lg-3">
          		<label>Columnas</label>
          		<input id="columnas" class="form-control form-control-sm" type="number" placeholder="Ej: 23">
          	</div>
      	</div>
    </div>
    <div class="card-footer">
      <button onclick="guardarBodega();" id="btnGuardarBodega" data-loading-text="Guardando..." class="btn btn-success btn-block"><i class="fa fa-save"></i> Guardar</button>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Listado de bodegas</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
    	<div class="row" id="contenedorTabla">

    	</div>
    </div>
   </div>
</section>
    <div class="modal fade" id="modalModificarBodega">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Modificar bodega</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              	<div class="row">
              		<input type="hidden" id="idBodegaModificar" value="">
		      		<div class="form-group col-lg-12">
		          		<label>Nombre de la bodega</label>
		          		<input id="nombreBodegaModificar" class="form-control form-control-sm" type="text" placeholder="Ej: Bodega 1">
		          	</div>
                 <div class="col-lg-12">
                  <label>Número</label>
                  <input id="numeroBodegaModificar" class="form-control form-control-sm" type="number" placeholder="Ej: 15">
                </div>
		          	<div class="form-group col-lg-12">
		          		<label>Filas</label>
		          		<input id="filasModificar" class="form-control form-control-sm" type="number" placeholder="Ej: 30">
		          	</div>
		          	<div class="form-group col-lg-12">
		          		<label>Columnas</label>
		          		<input id="columnasModificar" class="form-control form-control-sm" type="number" placeholder="Ej: 14">
		          	</div>
	      		</div>
	      		<div class="row">
	      			<div class="col-lg-12">
	      				<button onclick="modificarBodega();" id="btnModificarBodega" data-loading-text="Modificando..." class="btn btn-success btn-block"><i class="fa fa-save"></i> Guardar</button>
	      			</div>
	      		</div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>

            </div>
          </div>
        </div>
    </div>


<script type="text/javascript">
	$(document).ready(function() {
	    obtenerBodegas();
	});
	function modificarBodega(){

		
		var id = document.getElementById('idBodegaModificar').value;
		const indexBodega = arrayBodegas.findIndex(x=>x.id === parseInt(id));
		if(indexBodega == -1){
			presentarMensaje('error','Error','La bodega seleccionada no existe');
		}else{
			console.log(indexBodega)
			var nombreBodega = document.getElementById('nombreBodegaModificar').value;
      var numeroBodega = document.getElementById('numeroBodegaModificar').value;
		    var filas = document.getElementById('filasModificar').value;
		    var columnas = document.getElementById('columnasModificar').value;

			Swal.fire({
			  title: 'Estás segur@ de modificar la bodega: '+nombreBodega+'?',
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
	            	nombreBodega:nombreBodega,
                numeroBodega:numeroBodega,
	            	filas:filas,
	            	columnas:columnas,
	            	tipoPeticion:2,
		            _token:_token
	            };
	            $.ajax({
	                url : '<?php echo e(url("bodegas")); ?>/'+id,
	                type: 'put',
	                dataType: 'JSON',
	                data:data,
	                beforeSend: function(){
	                    $("#btnModificarBodega").button('loading');
	                },
	                uploadProgress: function(event,position,total,percentComplete){

	                },
	                success: function(data){  
	                  console.log(data);
	                    if(data.validar==true){
	                    	var res = data.objBodega;
                        var produccion = '<p style="color:red;"><i class="fa fa-pencil"></i> En configuración</p>';
                        if(res.produccion == true){
                          produccion = '<p style="color:green;"><i class="fa fa-check"></i> Está en producción</p>';
                        }

		                	var botonConfigurar = '<a href="<?php echo e(url("bodegaconfiguracion")); ?>/'+res.id+'" class="btn btn-warning btn-block"><i class="fa fa-cogs"></i> Configurar</a>';
		                		
	                		var botonModificar = '<button data-toggle="modal" data-target="#modalModificarBodega" onclick="presentarModalModificarBodega('+res.id+','+indexBodega+');" class="btn btn-primary btn-block"><i class="fa fa-pencil"></i> Modificar</button>';
	                		var botonEliminar = '<button data-loading-text="Eliminando..." id="btnEliminarBodega'+indexBodega+'" onclick="eliminarBodega('+res.id+','+indexBodega+');" class="btn btn-danger btn-block"><i class="fa fa-trash"></i> Eliminar</button>';
	                		var opciones = botonConfigurar + botonModificar + botonEliminar;
	                		var obj = {
	                			i:(indexBodega+1),
	                			...res,
                        produccion:produccion,
	                			opciones:opciones
	                		};
	              			var table = $("#tablaBodegas").DataTable();
                      table.row(indexBodega).data(obj);
		             
                       
                      arrayBodegas[indexBodega] = obj;
                        



	                        presentarMensaje('success','Correcto',data.mensaje);
	                    }else{
	                        presentarMensaje('error','Error',data.mensaje);
	                    }
	                     $("#btnModificarBodega").button('reset');
	                },
	                complete: function(){

	                },
	                error: function(xhr, textStatus, errorThrown) {
	                    $("#btnModificarBodega").button('reset');
	                    presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
	                }
	            }); 
			 
			  }
			})
		}
		
	}
	function presentarModalModificarBodega(id){
		var listaBodegaFiltro = arrayBodegas.filter(x=>x.id === id);
		if(listaBodegaFiltro.length == 0){
			 presentarMensaje('error','Error','La bodega seleccionada no existe');
		}else{
			document.getElementById('idBodegaModificar').value = id;
			document.getElementById('nombreBodegaModificar').value = listaBodegaFiltro[0].descripcionBodega;
      document.getElementById('numeroBodegaModificar').value = listaBodegaFiltro[0].numeroBodega;
	    document.getElementById('filasModificar').value = listaBodegaFiltro[0].filas;
	    document.getElementById('columnasModificar').value = listaBodegaFiltro[0].columnas;
		}
		console.log(listaBodegaFiltro);
	}
	function eliminarBodega(id,i){
		const indexBodega = arrayBodegas.findIndex(x=>x.id === id);
		if(indexBodega == -1){
			presentarMensaje('error','Error','La bodega seleccionada no existe, recarga la página');
		}else{
			var nombreBodega = arrayBodegas[indexBodega].descripcionBodega;
      var numeroBodega = arrayBodegas[indexBodega].numeroBodega;
			Swal.fire({
			  title: 'Estás segur@ de eliminar la bodega: '+nombreBodega+' '+numeroBodega+'?',
			  text: "No podrás revertir esto!",
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Si, deseo eliminar!',
			  cancelButtonText: 'Cancelar'
			}).then((result) => {
			  if (result.isConfirmed) {
			    var _token = document.getElementsByName('_token')[0].value;
	            var data = {
	            	tipoPeticion:2,
		            _token:_token
	            };
	            $.ajax({
	                url : '<?php echo e(url("bodegas")); ?>/'+id,
	                type: 'delete',
	                dataType: 'JSON',
	                data:data,
	                beforeSend: function(){
	                    $("#btnEliminarBodega"+i).button('loading');
	                },
	                uploadProgress: function(event,position,total,percentComplete){

	                },
	                success: function(data){  
	                  console.log(data);
	                    if(data.validar==true){
	                        presentarMensaje('success','Correcto',data.mensaje);
	                        $("#filaBodega"+indexBodega).remove();
	                    }else{
	                        presentarMensaje('error','Error',data.mensaje);
	                    }
	                     $("#btnEliminarBodega"+i).button('reset');
	                },
	                complete: function(){

	                },
	                error: function(xhr, textStatus, errorThrown) {
	                    $("#btnEliminarBodega"+i).button('reset');
	                    presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
	                }
	            }); 
			    
			  }
			})
		}
	}

	var arrayBodegas = [];
	function obtenerBodegas(){
		
        var _token = document.getElementsByName('_token')[0].value;
        var data = {
        	tipoPeticion:2,
            _token:_token
        };
        $.ajax({
            url : '<?php echo e(url("obtenerbodegas")); ?>',
            type: 'post',
            dataType: 'JSON',
            data:data,
            beforeSend: function(){

            },
            uploadProgress: function(event,position,total,percentComplete){

            },
            success: function(data){  
              console.log(data);
                if(data.validar==true){
                	arrayBodegas = [];
                	data.listaBodegas.forEach(function(res, index, array){
                    var produccion = '<p style="color:red;"><i class="fa fa-pencil"></i> En configuración</p>';
                    if(res.produccion == true){
                      produccion = '<p style="color:green;"><i class="fa fa-check"></i> Está en producción</p>';
                    }
                		var botonConfigurar = '<a href="<?php echo e(url("bodegaconfiguracion")); ?>/'+res.id+'" class="btn btn-warning btn-block"><i class="fa fa-cogs"></i> Configurar</a>';

                		var botonModificar = '<button data-toggle="modal" data-target="#modalModificarBodega" onclick="presentarModalModificarBodega('+res.id+','+index+');" class="btn btn-primary btn-block"><i class="fa fa-pencil"></i> Modificar</button>';
                		var botonEliminar = '<button data-loading-text="Eliminando..." id="btnEliminarBodega'+index+'" onclick="eliminarBodega('+res.id+','+index+');" class="btn btn-danger btn-block"><i class="fa fa-trash"></i> Eliminar</button>';
                		var opciones = botonConfigurar +  botonModificar + botonEliminar;
                		var obj = {
                			i:(index+1),
                			...res,
                      produccion:produccion,
                			opciones:opciones
                		};
                		arrayBodegas.push(obj);
                	});

                	$("#contenedorTabla").html('<div class="table-responsive col-lg-12"><table id="tablaBodegas" class="table"></table></div>');

                    $('#tablaBodegas').DataTable({
                        destroy: true,
                        order: [],
                        data: arrayBodegas,
                        'createdRow': function( row, data, dataIndex ) {
                            $(row).attr('id', 'filaBodega'+dataIndex);
                            if(data.estado == false){
                                $(row).attr('style', 'background-color: #FFBBBB;');
                            }
                        },
                        'columnDefs': [
                             {
                                'targets': 0,
                                'createdCell':  function (td, cellData, rowData, row, col) {
                                   $(td).attr('id', 'nombreBodega'+row); 
                                }
                             },
                             {
                                'targets': 1,
                                'createdCell':  function (td, cellData, rowData, row, col) {
                                   $(td).attr('id', 'numeroBodega'+row); 
                                }
                             },
                             {
                                'targets': 4,
                                'createdCell':  function (td, cellData, rowData, row, col) {
                                   $(td).attr('class', 'text-center');
                                }
                             }
                        ],
                        columns: [
                        	{
                        		title:'#',
                        		data:'i'
                        	},
                            {
                                title: 'Nombre',
                                data: 'descripcionBodega',
                            },
                            {
                                title: 'Número',
                                data: 'numeroBodega',
                            },
                            {
                                title: 'Filas',
                                data: 'filas',
                            },
                            {
                                title: 'Columnas',
                                data: 'columnas',
                            },
                            {
                                title: 'Estado',
                                data: 'produccion',
                            },
                            {
                                title: 'Opciones',
                                data:'opciones'
                            }
                            
                        ],
                    }); 
                }else{
                    presentarMensaje('error','Error',data.mensaje);
                }
            },
            complete: function(){

            },
            error: function(xhr, textStatus, errorThrown) {
                presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
            }
        }); 
        
	}
	function limpiarFormularioGuardarBodega(){
		document.getElementById('nombreBodega').value = "";
    document.getElementById('numeroBodega').value = "";
        document.getElementById('filas').value = "";
        document.getElementById('columnas').value = "";
	}
	function guardarBodega(){
		var nombreBodega = document.getElementById('nombreBodega').value;
    var numeroBodega = document.getElementById('numeroBodega').value;
        var filas = document.getElementById('filas').value;
        var columnas = document.getElementById('columnas').value;
        if(nombreBodega == null || nombreBodega == ""){
             presentarMensaje('error','Error','Ingresa el nombre de la bodega');
        }else if(numeroBodega == null || numeroBodega == "" || numeroBodega <= 0){
            presentarMensaje('error','Error','Ingresa el número de la bodega');
        }else if(filas == null || filas == "" || filas <= 0){
            presentarMensaje('error','Error','Ingresa las filas');
        }else  if(columnas == null || columnas == "" || columnas <= 0){
            presentarMensaje('error','Error','Ingresa las columnas');
        }else{
            var _token = document.getElementsByName('_token')[0].value;
            var data = {
            	tipoPeticion:2,
	            nombreBodega:nombreBodega,
              numeroBodega:numeroBodega,
	            filas:filas,
	            columnas:columnas,
	            _token:_token
            };
            $.ajax({
                url : '<?php echo e(url("bodegas")); ?>',
                type: 'post',
                dataType: 'JSON',
                data:data,
                beforeSend: function(){
                    $("#btnGuardarBodega").button('loading');
                },
                uploadProgress: function(event,position,total,percentComplete){

                },
                success: function(data){  
                  console.log(data);
                    if(data.validar==true){
                        presentarMensaje('success','Correcto',data.mensaje);
                        obtenerBodegas();
                        limpiarFormularioGuardarBodega();
                    }else{
                        presentarMensaje('error','Error',data.mensaje);
                    }
                     $("#btnGuardarBodega").button('reset');
                },
                complete: function(){

                },
                error: function(xhr, textStatus, errorThrown) {
                    $("#btnGuardarBodega").button('reset');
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

<?php $__env->startSection('titulo','Duna | Bodega'); ?>
<?php echo $__env->make('layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\001backDuna\000backDuna\resources\views/web/bodegas/bodegas.blade.php ENDPATH**/ ?>