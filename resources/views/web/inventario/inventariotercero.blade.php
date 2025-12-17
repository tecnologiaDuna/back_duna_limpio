 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Inventario Terceros</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Inventario Terceros</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
	<div class="card card-success">
		<div class="card-header">
	      <h3 class="card-title">Formulario Inventario Terceros</h3>
	      <div class="card-tools">

	      </div>
	    </div>
	    <div class="card-body">
	    	<div class="row">
	    		<div class="col-lg-6">
	    			<div class="form-group">
	    				<label for="cliente">Clientes</label>
	    				<select onchange="seleccionarCliente();" class="form-control select2bs4 select2-danger" style="width: 100%;" id="selectClientes">
							<option value="0">Escribe el nit del cliente</option>
							@foreach($arrayRetorno['listaClientes'] as $value)
	    					<option value="{{$value->id}}">{{$value->nit}}</option>
	    					@endforeach
						</select>
						<label for="cliente">Razón social</label>
						<input disabled="" value="" step="1" type="text" class="form-control" name="cliente" id="cliente">
    					<input value="" step="1" type="hidden" class="form-control" name="idCliente" id="idCliente">

	    			</div>
	    		</div>
	    		<div class="col-lg-6">
	    			<div class="form-group">
	    				<label for="selectBodega">Bodegas</label>
	    				<select onchange="cargarBodegaConfiguracion();" id="selectBodega" class="form-control">
	    					<option value="0">SELECCIONA UNA BODEGA</option>
	    					@foreach($arrayRetorno['listaBodegas'] as $value)
	    					<option value="{{$value->id}}">{{$value->descripcionBodega}} {{$value->numeroBodega}}</option>
	    					@endforeach
	    				</select>
	    			</div>
	    		</div>
    		</div>
    		<div class="row">
	    		<div class="col-lg-12" id="contenedorMatriz">
	    		</div>
	    	</div>
	    	<div id="contenedorFormularioProductos" style="display:none;">
	  			<div class="row">
	  				<div class="col-lg-6">
	  					<div class="form-group">
	  						<button onclick="sincronizarProductos();" type="button" class="btn btn-success btn-block" title="Sincronizar productos">
					          <i class="fa fa-download"></i> Sincronizar productos
					        </button>
  						</div>
		    			<div class="form-group">
		    				<select onchange="seleccionarProducto();" class="form-control select2bs4 select2-danger" style="width: 100%;" id="selectProducto">
								<option value="0">Escribe la referecia del producto</option>
							</select>
		    			</div>
		    			
		    			<div class="form-group">
		    				<div class="form-group">
			    				<label for="cajas">Cajas</label>
			    				<input value="0" step="1" type="number" class="form-control" name="cajas" id="cajas">
		    				</div>
		    			</div>
		    			<div class="form-group">
		    				<label for="cantidad">Unidades por caja</label>
		    				<input value="0" step="1" type="number" class="form-control" name="cantidad" id="cantidad">
		    			</div>
		    		</div>
		    		<div class="col-lg-6" id="contenedorDescripcionProducto">
		    		</div>
	  			</div>
	    		<div class="row">
	    			<div class="col-lg-12" id="contenedorTablaProductos">
	    				
	    			</div>
	    		</div>	
	    		<div class="row">
	    			<div class="col-lg-12">
	    				<div class="card card-primary">
	    					<div class="card-header">
						      <h3 class="card-title">Inventario actual</h3>
						       <div class="card-tools">
				                  <button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
				                    <i class="fas fa-minus"></i>
				                  </button>
				                </div>
						    </div>
			           
				              <div class="card-body" style="display: block;">
				               	<div class="row">
				               		<div class="col-lg-12" id="contenedorInventarioActual"></div>
				               	</div>
				              </div>
	            		</div>
	    			</div>
	    		</div>	
			</div>
	    </div>
	</div>

</section>
<div id="modalNiveles" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modalNiveles" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="titluloModalNiveles"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
      	<div id="contenedorFormularioModalNiveles"></div>
      	
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
	function guardarInventarioServidor(){
		var idConfiguracionBodega = parseInt($("#idConfiguracionBodega").val());
		var idCliente = parseInt($("#idCliente").val());
		var cliente = $("#cliente").val();

		Swal.fire({
		  title: 'Estás segur@ de guardar el inventario del cliente : '+cliente+'?',
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Si, deseo guardar!',
		  cancelButtonText: 'Cancelar'
		}).then((result) => {
		  	if (result.isConfirmed) {
				if(localStorage.getItem('listaProductosTerceroStorage')){
					var listaProductosTerceroStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage'));
					if(listaProductosTerceroStorage.length > 0){
						var listaProductosTerceroStorageGuardar = listaProductosTerceroStorage.filter(x=>x.idCliente === idCliente && x.idConfiguracionBodega === idConfiguracionBodega);
						if(listaProductosTerceroStorageGuardar.length == 0){
							presentarMensaje('error','Error','No hay productos para guardar');
						}else{

							var _token = document.getElementsByName('_token')[0].value;
					        var data = {
					        	tipoPeticion:2,
					        	objProductos:listaProductosTerceroStorageGuardar,
					            _token:_token
					        };
					        $.ajax({
					            url : '{{url("inventarioduna")}}',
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
					            		var listaProductosTerceroStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage'));

					            		listaProductosTerceroStorageGuardar.forEach(res=>{
					            			var referencia = res.mi_artic;
					            			var idCliente = res.idCliente;
					            			var idConfiguracionBodega = res.idConfiguracionBodega;
					            			const indexProducto = listaProductosTerceroStorage.findIndex(x=>x.idCliente === idCliente && x.idConfiguracionBodega === idConfiguracionBodega && x.mi_artic === referencia);
					            				if(indexProducto !== -1){
													listaProductosTerceroStorage.splice(indexProducto, 1);
								            		
												}
					            		});
					            		localStorage.setItem('listaProductosTerceroStorage',JSON.stringify(listaProductosTerceroStorage));
					            		cargarTabla(idConfiguracionBodega);
					            		cargarFormularioDuna();
					            		cargarInventarioActual(idConfiguracionBodega);
					          			presentarMensaje('success','Correcto',data.mensaje);
					            		//cargarTabla();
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
					}else{
						presentarMensaje('error','Error','El producto seleccionado no existe');
					}
					
				}else{
					presentarMensaje('error','Error','El producto seleccionado no existe');
				}
			}
		});
	}
	function eliminarProducto(i,idConfiguracionBodega,idCliente,referencia,descripcion){
		Swal.fire({
		  title: 'Estás segur@ de eliminar : '+descripcion+'?',
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Si, deseo eliminar!',
		  cancelButtonText: 'Cancelar'
		}).then((result) => {
		  	if (result.isConfirmed) {
				if(localStorage.getItem('listaProductosTerceroStorage')){
					var listaProductosTerceroStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage'));
					if(listaProductosTerceroStorage.length > 0){
						const indexProducto = listaProductosTerceroStorage.findIndex(x=>x.idCliente === idCliente && x.idConfiguracionBodega === idConfiguracionBodega && x.mi_artic === referencia);
						if(indexProducto !== -1){
							listaProductosTerceroStorage.splice(indexProducto, 1);
		            		localStorage.setItem('listaProductosTerceroStorage',JSON.stringify(listaProductosTerceroStorage));
		            		cargarTabla(idConfiguracionBodega);
		            		cargarFormularioDuna();
						}else{
							presentarMensaje('error','Error','El producto seleccionado no existe');
						}
					}else{
						presentarMensaje('error','Error','El producto seleccionado no existe');
					}
					
				}else{
					presentarMensaje('error','Error','El producto seleccionado no existe');
				}
			}
		});
	}

	function cargarTabla(idConfiguracionBodega){
		var idCliente = $("#idCliente").val();
		if(localStorage.getItem('listaProductosTerceroStorage')){
			var listaProductoStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage')).filter(x=>x.idConfiguracionBodega === idConfiguracionBodega).reverse();
			var filaProductos = [];
			var contador = listaProductoStorage.length;
			listaProductoStorage.forEach(res=>{
				var botonEliminar = '<button class="btn btn-danger btn-sm" id="btnEliminar'+contador+'" title="Eliminar '+res.mi_desc+'" onclick="eliminarProducto('+contador+','+idConfiguracionBodega+','+idCliente+',\''+res.mi_artic+'\',\''+res.mi_desc+'\')"><i class="fa fa-trash"></i> </button>';



				var botones = botonEliminar;
				filaProductos = filaProductos + '<tr>'+ 
					'<td>'+contador+'</td>'+
					'<td>'+res.cliente+'</td>'+
					'<td>'+res.mi_artic+'</td>'+
					'<td>'+res.mi_desc+'</td>'+
					'<td style="text-align:center;">'+res.cantidad+'</td>'+
					'<td style="text-align:center;">'+res.cajas+'</td>'+
					'<td style="text-align:center;">'+res.totalUnidades+'</td>'+
					'<td style="text-align:center;">'+res.codigoImportacion+'</td>'+
					'<td style="text-align:center;">'+res.comentario+'</td>'+
					'<td>'+botones+'</td>'+
				'</tr>';
				contador--;
			});

			var tabla = '';
			if(filaProductos != ""){
				var botonGuardar = '<button onclick="guardarInventarioServidor();" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Guardar en el servidor</button>';
				tabla = '<div class="table-resposive">'+
					'<table class="table table-bordered table-striped dataTable dtr-inline">'+
						'<tbody>'+
							'<tr>'+
								'<td>#</td>'+
								'<td>Cliente</td>'+
								'<td>Referencia</td>'+
								'<td>Descripción</td>'+
								'<td style="text-align:center;">Cantidad</td>'+
								'<td style="text-align:center;">Cajas</td>'+
								'<td style="text-align:center;">Total unidades</td>'+
								'<td>Código importación</td>'+
								'<td>Comentario</td>'+
								'<td>Opciones</td>'+
							'</tr>'+
							filaProductos+
							'<tr>'+
								'<td colspan="10">'+botonGuardar+'</td>'+
							'</tr>'+
						'</tbody>'+
					'</table>'+
				'</div>';
			}
			$("#contenedorTablaProductos").html(tabla);
		}
		

	}
	function anadirProducto(referencia){
		var idConfiguracionBodega = parseInt($("#idConfiguracionBodega").val());
		var idCliente = parseInt($("#idCliente").val());
		var cliente = $("#cliente").val();
		var cantidad = parseInt($("#cantidad").val());
		var cajas = parseInt($("#cajas").val());
		var codigoImportacion = $("#codigoImportacion").val();
		var comentario = $("#comentario").val();
		var listaProductoFiltro = listaProductos.filter(x=>x.mi_artic === referencia);
		if(listaProductoFiltro.length == 0){
			 presentarMensaje('error','Error','El producto seleccionado no existe');
		}else if(cantidad == null || cantidad == 0 || cantidad < 1){
			presentarMensaje('error','Error','Ingresa la cantidad');
		}else if(cajas == null || cajas == 0 || cajas < 1){
			presentarMensaje('error','Error','Ingresa las cajas');
		}else if(codigoImportacion == null || codigoImportacion == ""){
			presentarMensaje('error','Error','Ingresa el código de importación');
		}else if(comentario == null || comentario == ""){
			presentarMensaje('error','Error','Ingresa un comentario');
		}else{
			var producto = listaProductoFiltro[0];
			if(localStorage.getItem('listaProductosTerceroStorage')){
				var listaProductoStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage'));
				var listaProductoStorageFiltro = listaProductoStorage.filter(x=>x.idCliente === idCliente && x.idConfiguracionBodega === idConfiguracionBodega && x.mi_artic === referencia);
				if(listaProductoStorageFiltro.length > 0){
					presentarMensaje('error','Error','El producto seleccionado ya existe, verifica en la tabla de abajo');
				}else{
					var totalUnidades = parseFloat(cajas)*parseFloat(cantidad);
			
					var obj = {
						idCliente:idCliente,
						cliente:cliente,
						idConfiguracionBodega:idConfiguracionBodega,
						cajas:cajas,
						cantidad:cantidad,
						totalUnidades:totalUnidades,
						codigoImportacion:codigoImportacion,
						comentario:comentario,
						...producto
					};
					listaProductoStorage.push(obj);
					localStorage.setItem('listaProductosTerceroStorage',JSON.stringify(listaProductoStorage));
					presentarMensaje('success','Correcto','Producto añadido exitosamente');
					cargarFormularioDuna();
					cargarTabla(idConfiguracionBodega);
				}
			}else{
				var totalUnidades = parseFloat(cajas)*parseFloat(cantidad);
				var obj = [{
					idCliente:idCliente,
					cliente:cliente,
					idConfiguracionBodega:idConfiguracionBodega,
					cajas:cajas,
					cantidad:cantidad,
					totalUnidades:totalUnidades,
					codigoImportacion:codigoImportacion,
					comentario:comentario,
					...producto
				}];
				localStorage.setItem('listaProductosTerceroStorage',JSON.stringify(obj));
				presentarMensaje('success','Correcto','Producto añadido exitosamente');
				cargarFormularioDuna();
				cargarTabla(idConfiguracionBodega);
			}
			
		}
	}
	function seleccionarProducto(){
		
		var referencia = $('#selectProducto').val();
		if(referencia == "" || referencia == "0"){
			$("#contenedorDescripcionProducto").html('');
		}else{
			var listaProductoFiltro = listaProductos.filter(x=>x.mi_artic === referencia);
			var descripcion = "";
			if(listaProductoFiltro.length > 0){
				descripcion = listaProductoFiltro[0].mi_desc;
			}
			console.log(descripcion)
			var formulario = '<div class="row">'+
				'<div class="col-lg-6">'+
					'<div class="form-group">'+
						'<label for="codigoImportacion">Código importación</label>'+
						'<input id="codigoImportacion" name="codigoImportacion" type="text" class="form-control">'+
					'</div>'+
				'</div>'+
				'<div class="col-lg-6">'+
					'<div class="form-group">'+
						'<label for="comentario">Comentario</label>'+
						'<input id="comentario" name="comentario" type="text" class="form-control">'+
					'</div>'+
				'</div>'+
			'</div>';
			var contenedor = '<p style="font-size:18px;font-weight:bold;">Referencia: '+referencia+'</p>'+
			'<p style="font-size:18px;font-weight:bold;">Descripción: '+descripcion+'</p>'+
			formulario+
			'<div class="form-group">'+
				'<button onclick="anadirProducto(\''+referencia+'\');" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Añadir</button>'+
			'</div>';

			$("#contenedorDescripcionProducto").html(contenedor);

		}

	}
	function cargarFormularioDuna(){
		var idConfiguracionBodega = parseInt($("#idConfiguracionBodega").val());
		var idCliente = $("#idCliente").val();
		var listaProductosTerceroStorage = [];
		if(localStorage.getItem('listaProductosTerceroStorage')){
			listaProductosTerceroStorage = JSON.parse(localStorage.getItem('listaProductosTerceroStorage'));
		}
		$("#cantidad").val(0);
		$("#cajas").val(0);
		var optionSelectProductos = '<option value="0">Escribe la referecia del producto</option>';
		listaProductos.forEach(res=>{
			var listaProductosTerceroStorageFiltro = listaProductosTerceroStorage.filter(x=>x.idCliente.toString() === idCliente && x.mi_artic === res.mi_artic && x.idConfiguracionBodega === idConfiguracionBodega);
			if(listaProductosTerceroStorageFiltro.length == 0){
			 optionSelectProductos = optionSelectProductos + '<option value="'+res.mi_artic+'">'+res.mi_artic+'</option>';
			}
		});
		$("#selectProducto").html(optionSelectProductos);
		$('.select2bs4').select2({
	      theme: 'bootstrap4'
	    });
	    $("#contenedorDescripcionProducto").html('');
	
	}
	function cargarNivelSeleccionado(idConfiguracionBodega){

		$("#modalNiveles").modal('hide');
		cargando('contenedorMatriz','Cargando...');
		var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.id === idConfiguracionBodega);
		console.log(listaConfiguracionBodegaFiltro)
		if(listaConfiguracionBodegaFiltro.length > 0){
			var listaPrecioClienteFiltro = listaPrecioCliente.filter(x=>x.idNivel === listaConfiguracionBodegaFiltro[0].idNivel);
			var precioTarifa = "$0.00";
			if(listaPrecioClienteFiltro.length > 0){
				precioTarifa = "$"+listaPrecioClienteFiltro[0].precioTarifa;
			}


			var menuSuperior = '<div class="row"><div class="col-lg-12">'+
				'<button onclick="cargarBodegaConfiguracion();" class="btn btn-danger btn-block"><i class="fa fa-angle-left"></i> Volver a la bodega</button>'+
			'</div></div>'+
			'<div class="row"><div class="col-lg-12">'+'<ol class="breadcrumb float-sm-left">'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionPasillo+'</li>'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionBloque+'</li>'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionModulo+'</li>'+
          	'<li class="breadcrumb-item active">'+listaConfiguracionBodegaFiltro[0].descripcionNivel+'</li>'+
          	'<li class="breadcrumb-item active">'+listaConfiguracionBodegaFiltro[0].codigo+'</li>'+
          	'<li class="breadcrumb-item active">'+precioTarifa+'</li>'+
        	'</ol>'+'</div></div>';
			var formulario = menuSuperior+'<input id="idConfiguracionBodega" type="hidden" value="'+idConfiguracionBodega+'">';
			setTimeout(function(){
				$("#contenedorMatriz").html(formulario);
				$("#contenedorFormularioProductos").removeAttr('style');
				$("#contenedorFormularioProductos").attr('style','display: block');
				cargarTabla(idConfiguracionBodega);
				cargarFormularioDuna();
				cargarInventarioActual(idConfiguracionBodega);
			},1000);
		}
	}
	function cargarInventarioActual(idConfiguracionBodega){
	
		var idCliente = parseInt($("#idCliente").val());
		var _token = document.getElementsByName('_token')[0].value;
        var data = {
        	tipoPeticion:2,
        	idConfiguracionBodega:idConfiguracionBodega,
        	idCliente:idCliente,
            _token:_token
        };
        $.ajax({
            url : '{{url("cargarinventarioduna")}}',
            type: 'post',
            dataType: 'JSON',
            data:data,
            beforeSend: function(){
                cargando('contenedorInventarioActual','Cargando...');
            },
            uploadProgress: function(event,position,total,percentComplete){

            },
            success: function(data){  
              console.log(data);

                if(data.validar==true){
                	var filas = '';
                	var contador = 1;
                	data.listaInventario.forEach(res=>{
                		var unidadesPorCaja = parseInt(res.unidades)/parseInt(res.cajas);
                		filas = filas + '<tr>'+
                			'<td>'+contador+'</td>'+
                			'<td>'+res.fechaMovimiento+'</td>'+
                			'<td>'+res.referenciaProducto+'</td>'+
                			'<td>'+res.descripcionProducto+'</td>'+
                			'<td>'+res.cajas+'</td>'+
                			'<td>'+unidadesPorCaja+'</td>'+
                			'<td>'+res.unidades+'</td>'+
                			'<td>'+res.codigoImportacion+'</td>'+
                			'<td>'+res.comentario+'</td>'+
                		'</tr>';
                		contador++;
                	});
                	var tabla = '';
                	if(filas != ''){
                		tabla = '<table class="table table-bordered table-striped dataTable dtr-inline">'+
                			'<tbody>'+
                				'<tr>'+
                					'<th>#</th>'+
                					'<th>Fecha movimiento</th>'+
                					'<th>Referencia</th>'+
                					'<th>Descripción</th>'+
                					'<th>Cajas</th>'+
                					'<th>Unidades por caja</th>'+
                					'<th>Total Unidades</th>'+
                					'<th>Código importación</th>'+
                					'<th>Comentario</th>'+
                				'</tr>'+
                				filas+
                			'</tbody>'+

                		'</table>';
                		
                	}
                	$("#contenedorInventarioActual").html(tabla);
                }else{
                    $("#contenedorInventarioActual").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  data.mensaje+
		                '</div>');
                }
                
            },
            complete: function(){

            },
            error: function(xhr, textStatus, errorThrown) {
                 $("#contenedorInventarioActual").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  xhr.status+': '+xhr.statusText+
		                '</div>');
            }
        }); 
	}
</script>














<script type="text/javascript">
/*	function cargarNivelSeleccionado(idConfiguracionBodega){

		$("#modalNiveles").modal('hide');
		cargando('contenedorMatriz','Cargando...');
		var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.id === idConfiguracionBodega);
		console.log(listaConfiguracionBodegaFiltro)
		if(listaConfiguracionBodegaFiltro.length > 0){
			var menuSuperior = '<div class="row"><div class="col-lg-12">'+
				'<button onclick="cargarBodegaConfiguracion();" class="btn btn-danger btn-block"><i class="fa fa-angle-left"></i> Volver a la bodega</button>'+
			'</div></div>'+
			'<div class="row"><div class="col-lg-12">'+'<ol class="breadcrumb float-sm-left">'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionPasillo+'</li>'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionBloque+'</li>'+
          	'<li class="breadcrumb-item">'+listaConfiguracionBodegaFiltro[0].descripcionModulo+'</li>'+
          	'<li class="breadcrumb-item active">'+listaConfiguracionBodegaFiltro[0].descripcionNivel+'</li>'+
          	'<li class="breadcrumb-item active">'+listaConfiguracionBodegaFiltro[0].codigo+'</li>'+
        	'</ol>'+'</div></div>';
			var formulario = menuSuperior+'<input id="idConfiguracionBodega" type="hidden" value="'+idConfiguracionBodega+'">';
			setTimeout(function(){
				$("#contenedorMatriz").html(formulario);
				$("#contenedorFormularioProductos").removeAttr('style');
				$("#contenedorFormularioProductos").attr('style','display: block');
				cargarTabla(idConfiguracionBodega);
				cargarFormularioDuna();
				cargarInventarioActual(idConfiguracionBodega);
			},1000);
		}
	}
	function cargarInventarioActual(idConfiguracionBodega){
		var idCliente = parseInt($("#idCliente").val());
		var _token = document.getElementsByName('_token')[0].value;
        var data = {
        	tipoPeticion:2,
        	idConfiguracionBodega:idConfiguracionBodega,
        	idCliente:idCliente,
            _token:_token
        };
        $.ajax({
            url : '{{url("cargarinventarioduna")}}',
            type: 'post',
            dataType: 'JSON',
            data:data,
            beforeSend: function(){
                cargando('contenedorInventarioActual','Cargando...');
            },
            uploadProgress: function(event,position,total,percentComplete){

            },
            success: function(data){  
              console.log(data);
                if(data.validar==true){
                	var filas = '';
                	var contador = 1;
                	data.listaInventario.forEach(res=>{
                		var unidadesActuales = parseInt(res.totalIngresos) - parseInt(res.totalRetiros);
                		filas = filas + '<tr>'+
                			'<td>'+contador+'</td>'+
                			'<td>'+res.referenciaProducto+'</td>'+
                			'<td>'+res.descripcionProducto+'</td>'+
                			'<td>'+res.totalIngresos+'</td>'+
                			'<td>'+res.totalRetiros+'</td>'+
                			'<td>'+unidadesActuales+'</td>'+
                		'</tr>';
                		contador++;
                	});
                	var tabla = '';
                	if(filas != ''){
                		tabla = '<table class="table">'+
                			'<tbody>'+
                				'<tr>'+
                					'<th>#</th>'+
                					'<th>Referencia</th>'+
                					'<th>Descripción</th>'+
                					'<th>Ingresos</th>'+
                					'<th>Retiros</th>'+
                					'<th>Total</th>'+
                				'</tr>'+
                				filas+
                			'</tbody>'+

                		'</table>';
                		
                	}
                	$("#contenedorInventarioActual").html(tabla);
                }else{
                    $("#contenedorInventarioActual").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  data.mensaje+
		                '</div>');
                }
                
            },
            complete: function(){

            },
            error: function(xhr, textStatus, errorThrown) {
                 $("#contenedorInventarioActual").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  xhr.status+': '+xhr.statusText+
		                '</div>');
            }
        }); 
	}*/
</script>
<script type="text/javascript">
	function abirModalNiveles(idBodegaCelda,codigo){
		var idCliente = document.getElementById("idCliente").value;
		$("#titluloModalNiveles").html(codigo);
		var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.idBodegaCelda === idBodegaCelda);
		console.log(listaConfiguracionBodegaFiltro)
		var filas = '';
		listaConfiguracionBodegaFiltro.forEach(res=>{

			var listaPrecioClienteFiltro = listaPrecioCliente.filter(x=>x.idNivel === res.idNivel);
			var validarPrecio = false;
			var precioTarifa = 0;
			if(listaPrecioClienteFiltro.length > 0){
				validarPrecio = true;
				precioTarifa = "$"+listaPrecioClienteFiltro[0].precioTarifa+" por día";
			} 

			var idConfiguracionBodega = res.id;
			var url = '{{url("inventarioduna")}}/'+idConfiguracionBodega;
			var boton = '<a onclick="cargarNivelSeleccionado('+idConfiguracionBodega+');" style="cursor:pointer;">'+res.codigo+'</a>';
			var listaInventarioFiltro = listaInventario.filter(x=>x.idConfiguracionBodega === idConfiguracionBodega);
			if(listaInventarioFiltro.length > 0){
				var listaInvetarioClienteFiltro = listaInventarioFiltro.filter(x=>x.idCliente.toString() === idCliente);
				if(listaInvetarioClienteFiltro.length > 0){
					filas = filas + '<tr>'+ 
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:blue;">'+res.descripcionNivel+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:blue;">'+precioTarifa+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:blue;">'+boton+'</td>'+
					'</tr>';
				}else{
					filas = filas + '<tr>'+ 
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:red;">'+res.descripcionNivel+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:red;">'+precioTarifa+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:red;">'+res.codigo+'</td>'+
					'</tr>';
				}
			}else{
				filas = filas + '<tr>'+ 
					'<td style="font-weight:bold;text-align:center;vertical-align:middle">'+res.descripcionNivel+'</td>'+
					'<td style="font-weight:bold;text-align:center;vertical-align:middle">'+precioTarifa+'</td>'+
					'<td style="font-weight:bold;text-align:center;vertical-align:middle;">'+boton+'</td>'+
				'</tr>';
			}
			/*var idConfiguracionBodega = res.id;
			var url = '{{url("inventarioduna")}}/'+idConfiguracionBodega;
			var boton = '<a onclick="cargarNivelSeleccionado('+idConfiguracionBodega+');" style="cursor:pointer;">'+res.codigo+'</a>';
			if(res.idCliente != null){
				if(res.idCliente != idCliente){
					
					filas = filas + '<tr>'+ 
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:red;">'+res.descripcionNivel+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:red;">'+res.codigo+'</td>'+
					'</tr>';
				}else{
					filas = filas + '<tr>'+ 
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:blue;">'+res.descripcionNivel+'</td>'+
						'<td style="font-weight:bold;text-align:center;vertical-align:middle;color:white;background-color:blue;">'+boton+'</td>'+
					'</tr>';
				}
			}else{
				filas = filas + '<tr>'+ 
					'<td style="font-weight:bold;text-align:center;vertical-align:middle">'+res.descripcionNivel+'</td>'+
					'<td style="font-weight:bold;text-align:center;vertical-align:middle;">'+boton+'</td>'+
				'</tr>';
			}*/
			
		});
		var tabla = '';
		var tablaIndicaciones = '<div class="row"><div class="col-lg-2"></div><div class="col-lg-8"><table class="table table-bordered table-striped dataTable dtr-inline">'+
			'<tbody>'+
				'<tr>'+
					'<td>Disponible</td>'+
					'<td></td>'+
				'</tr>'+
				'<tr>'+
					'<td style="background-color:red; color:white;">Ocupada</td>'+
					'<td style="background-color:red; color:white;"></td>'+
				'</tr>'+
				'<tr>'+
					'<td style="background-color:blue; color:white;">Ocupada por el cliente</td>'+
					'<td style="background-color:blue; color:white;"></td>'+
				'</tr>'+
			'</tbody></table></div><div class="col-lg-2"></div></div>';
		if(filas != ''){
			tabla = '<div class="row"><div class="col-lg-2"></div><div class="col-lg-8"><table class="table table-bordered table-striped dataTable dtr-inline"><tbody>'+filas+'</tbody></table></div><div class="col-lg-2"></div></div>';
			$("#contenedorFormularioModalNiveles").html(tablaIndicaciones+tabla);
		}else{

		}
	}
</script>
<script type="text/javascript">
	var listaBodegaFila = [];
	var listaBodegaCelda = [];
	var listaModulos = [];
	var listaConfiguracionBodega = [];
	var listaInventario = [];
	var listaPrecioCliente = [];
	function cargarBodegaConfiguracion(){
		$("#contenedorFormularioProductos").attr('style','display: none');
		var idBodega = document.getElementById("selectBodega").value;
		var idCliente = document.getElementById("idCliente").value;
		if(idBodega == "" || idBodega == "0"){
			  $("#contenedorMatriz").html('');
		}else if(idCliente == "" || idCliente == "0"){
			  $("#contenedorMatriz").html('');
		}else{
			var _token = document.getElementsByName('_token')[0].value;
	        var data = {
	        	tipoPeticion:2,
	        	idBodega:idBodega,
	        	idCliente:idCliente,
	            _token:_token,
	        };
	        $.ajax({
	            url : '{{url("cargarbodegainventarioduna")}}',
	            type: 'post',
	            dataType: 'JSON',
	            data:data,
	            beforeSend: function(){
	                cargando('contenedorMatriz','Cargando bodega...');
	            },
	            uploadProgress: function(event,position,total,percentComplete){

	            },
	            success: function(data){  
	              console.log(data);
	                if(data.validar==true){
	                	listaPrecioCliente = data.listaPrecioCliente;
	                	listaBodegaFila = data.listaBodegaFila;
	                	listaBodegaCelda = data.listaBodegaCelda;
	                	listaModulos = data.listaModulos;
	                	listaConfiguracionBodega = data.listaConfiguracionBodega;
	                	listaInventario = data.listaInventario;
	                	var filaBodegaCelda = '';
	                	listaBodegaFila.forEach(res=>{
	                		var idBodegaFila = res.id;
	                		var listaBodegaCeldaFiltro = listaBodegaCelda.filter(x=>x.idBodegaFila === idBodegaFila);
	                		var celdas = '';
	                		listaBodegaCeldaFiltro.forEach(resBodegaCelda=>{
	                			var idBodegaCelda = resBodegaCelda.id;
	                			var listaModulosFiltro = listaModulos.filter(x=>x.idBodegaCelda === resBodegaCelda.id);
	                			if(listaModulosFiltro.length > 0){
	                				var colorFondo = 'background-color:'+listaModulosFiltro[0].colorFondo+';';
	                				var colorLetra = 'color:'+listaModulosFiltro[0].colorLetra+';';
	                				if(listaModulosFiltro[0].idBloque == null){
	                					celdas = celdas + '<td style="'+colorFondo+colorLetra+'">'+listaModulosFiltro[0].descripcionPasillo+'</td>';
	                				}else{
	                					var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.idBodegaCelda === idBodegaCelda);
	                					var title = '';
	                					var totalDisponibles = 0;
	                					var titleCliente = '';
	                					var totalDisponiblesCliente = 0;
	                					var titleOtroCliente = '';
	                					var totalUsadasOtroCliente = 0;
	                					listaConfiguracionBodegaFiltro.forEach(resNivel=>{
	                						
	                						var listaInventarioFiltro = listaInventario.filter(x=>x.idConfiguracionBodega === resNivel.id);
	                						if(listaInventarioFiltro.length > 0){
	                							var listaInvetarioClienteFiltro = listaInventarioFiltro.filter(x=>x.idCliente.toString() === idCliente);
	                							if(listaInvetarioClienteFiltro.length > 0){
	                								titleCliente = titleCliente +'\n'+ resNivel.codigo;
	                								totalDisponiblesCliente++;
	                							}else{
	                								titleOtroCliente = titleOtroCliente +'\n'+ resNivel.codigo;
	                								totalUsadasOtroCliente++;
	                							}
	                						}else{
	                							title = title +'\n'+ resNivel.codigo;
	                							totalDisponibles++;
	                						}


	                					});
	                					var disponibles = '<span title="'+title+'" class="badge bg-danger">'+totalDisponibles+'</span>';
	                					if(totalDisponibles > 0){
	                						disponibles = '<span title="'+title+'" class="badge bg-success">'+totalDisponibles+'</span>';
	                					}

	                					var disponiblesCliente = '';
	                					if(totalDisponiblesCliente > 0){
	                						disponiblesCliente = '<span title="'+titleCliente+'" class="badge bg-primary">'+totalDisponiblesCliente+'</span>';
	                					}

	                					var usadorOtroCliente = '';
	                					if(totalUsadasOtroCliente > 0){
	                						usadorOtroCliente = '<span title="'+titleOtroCliente+'" class="badge bg-danger">'+totalUsadasOtroCliente+'</span>';
	                					}

	                					var codigo = 'P'+listaModulosFiltro[0].numeroPasillo+'B'+listaModulosFiltro[0].letraBloque+'M'+listaModulosFiltro[0].letraModulo;
	                					celdas = celdas + '<td data-toggle="modal" data-target="#modalNiveles" onclick="abirModalNiveles('+idBodegaCelda+',\''+codigo+'\');" style="cursor:pointer;'+colorFondo+colorLetra+'">'+codigo+' '+disponibles+' '+disponiblesCliente+' '+usadorOtroCliente+'</td>';
	                				}
	                				
	                			}else{
	                				celdas = celdas + '<td></td>';
	                			}
	                		});
	                		filaBodegaCelda = filaBodegaCelda + '<tr>'+celdas+'</tr>';
	                		/*var idBodegaFila = res.id;
	                		var listaBodegaCeldaFiltro = listaBodegaCelda.filter(x=>x.idBodegaFila === idBodegaFila);
	                		var celdas = '';
	                		listaBodegaCeldaFiltro.forEach(resBodegaCelda=>{
	                			var idBodegaCelda = resBodegaCelda.id;
	                			var listaModulosFiltro = listaModulos.filter(x=>x.idBodegaCelda === resBodegaCelda.id);
	                			if(listaModulosFiltro.length > 0){
	                				var colorFondo = 'background-color:'+listaModulosFiltro[0].colorFondo+';';
	                				var colorLetra = 'color:'+listaModulosFiltro[0].colorLetra+';';
	                				if(listaModulosFiltro[0].idBloque == null){
	                					celdas = celdas + '<td style="'+colorFondo+colorLetra+'">'+listaModulosFiltro[0].descripcionPasillo+'</td>';
	                				}else{
	                					var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.idBodegaCelda === idBodegaCelda);
	                					var title = '';
	                					var totalDisponibles = 0;
	                					var totalDisponiblesCliente = 0;
	                					listaConfiguracionBodegaFiltro.forEach(resNivel=>{
	                						
	                						if(resNivel.idCliente == null){
	                							title = title +'\n'+ resNivel.codigo;
	                							totalDisponibles++;
	                						}else{
	                							if(resNivel.idCliente == idCliente){
	                								title = title +'\n'+ resNivel.codigo;
	                								totalDisponiblesCliente++;
	                							}
	                						}
	                					});

	                					var disponibles = '<span class="badge bg-danger">'+totalDisponibles+'</span>';
	                					if(totalDisponibles > 0){
	                						if(totalDisponibles >= 4){
	                							disponibles = '<span class="badge bg-success">'+totalDisponibles+'</span>';
	                						}else{
	                							disponibles = '<span class="badge bg-warning">'+totalDisponibles+'</span>';
	                						}
	                						
	                					}
	                					var disponiblesCliente = '';
	                					if(totalDisponiblesCliente > 0){
	                						disponiblesCliente = '<span class="badge bg-primary">'+totalDisponiblesCliente+'</span>';
	                					}
	                					var codigo = 'P'+listaModulosFiltro[0].numeroPasillo+'B'+listaModulosFiltro[0].letraBloque+'M'+listaModulosFiltro[0].letraModulo;
	                					celdas = celdas + '<td data-toggle="modal" data-target="#modalNiveles" title="'+title+'" onclick="abirModalNiveles('+idBodegaCelda+',\''+codigo+'\');" style="cursor:pointer;'+colorFondo+colorLetra+'">'+codigo+' '+disponibles+' '+disponiblesCliente+'</td>';
	                				}
	                				
	                			}else{
	                				celdas = celdas + '<td></td>';
	                			}
	                		});
	                		filaBodegaCelda = filaBodegaCelda + '<tr>'+celdas+'</tr>';*/
	                	});
	                	var tablaBodega = '<div class="table-responsive"><table class="table table-bordered table-striped dataTable dtr-inline">'+
	                		'<tbody>'+
	                			filaBodegaCelda+
	                		'</tbody>'+

	                	'</table></div>';
	                	$("#contenedorMatriz").html(tablaBodega);
	                }else{
	                	
	    
	                    $("#contenedorMatriz").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  data.mensaje+
		                '</div>');
	                }
	                
	            },
	            complete: function(){

	            },
	            error: function(xhr, textStatus, errorThrown) {
	            	$("#contenedorMatriz").html('<div class="alert alert-danger alert-dismissible">'+
		                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
		                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
		                  xhr.status+': '+xhr.statusText+
		                '</div>');
	            }
	        });
    	}
	}
</script>
<script type="text/javascript">
	var listaProductos = [];
	$(document).ready(function(){
		if(localStorage.getItem('productosTercero')){
		   listaProductos =	JSON.parse(localStorage.getItem('productosTercero'));
		}else{
			sincronizarProductos();
		}
	});
	function sincronizarProductos(){
		var _token = document.getElementsByName('_token')[0].value;
        var data = {
        	tipoPeticion:2,
            _token:_token
        };
        $.ajax({
            url : '{{url("sincronizarproductostercero")}}',
            type: 'post',
            dataType: 'JSON',
            data:data,
            beforeSend: function(){
            	
            	$("#selectProducto").attr('disabled','');
            	$("#cantidad").attr('disabled','');
            	$("#cajas").attr('disabled','');
                cargando('contenedorDescripcionProducto','Estamos sincronizando los productos de Terceros, esto puede tardar unos minutos...');
            },
            uploadProgress: function(event,position,total,percentComplete){

            },
            success: function(data){  
              console.log(data);
                if(data.validar==true){
            		listaProductos = data.listaProductos;
            		localStorage.setItem('productosTercero',JSON.stringify(listaProductos));
          			$("#contenedorDescripcionProducto").html('');
          			$('#selectProducto').prop("disabled", false); 
          			$('#cantidad').prop("disabled", false); 
          			$('#cajas').prop("disabled", false); 
            	//	cargarTabla();
                }else{
                    presentarMensaje('error','Error',data.mensaje);
                    $("#contenedorDescripcionProducto").html('');
                    $('#selectProducto').prop("disabled", false); 
          			$('#cantidad').prop("disabled", false); 
          			$('#cajas').prop("disabled", false); 
                }
                
            },
            complete: function(){

            },
            error: function(xhr, textStatus, errorThrown) {
               $("#contenedorDescripcionProducto").html('');
               $('#selectProducto').prop("disabled", false); 
          			$('#cantidad').prop("disabled", false); 
          			$('#cajas').prop("disabled", false); 
                presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
            }
        }); 
	}
</script>
<script type="text/javascript">
	var listaClientes = @json($arrayRetorno['listaClientes']);
	function seleccionarCliente(){
		var idCliente = $('#selectClientes').val();
		if(idCliente == "" || idCliente == "0"){
			$("#idCliente").val("");
			$("#cliente").val("");
			cargarBodegaConfiguracion();
		}else{
			console.log(idCliente)
			console.log(listaClientes)
			var listaClienteFiltro = listaClientes.filter(x=>x.id.toString() === idCliente);
			console.log(listaClienteFiltro)
			var razonSocial = "";
			if(listaClienteFiltro.length > 0){
				razonSocial = listaClienteFiltro[0].razonSocial;
			}
			console.log(razonSocial)
			$("#idCliente").val(idCliente);
			$("#cliente").val(razonSocial);
			cargarBodegaConfiguracion();
		}
	}
	$('.select2bs4').select2({
	    theme: 'bootstrap4'
	});
</script>
<script type="text/javascript">
	function cargando(contenedor,texto){
        $("#"+contenedor).html('<div style="justify-items: center;align-items:center;display: grid;"><div class="custom-loader"></div><p>'+texto+'</p></div>')
   	}

	function presentarMensaje(tipo,titulo,mensaje){
		Swal.fire(
		  titulo,
		  mensaje,
		  tipo
		);
 
	}
</script>
@endsection

@section('titulo','Terceros | Inventario')