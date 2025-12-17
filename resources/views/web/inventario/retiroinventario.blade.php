 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Retiro Inventario</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Retiro Inventario</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
	<div class="card card-success">

		<div class="card-header">
	      <h3 class="card-title">Formulario retiro Inventario</h3>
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
	    				<select onchange="cargarInventarioActual();" id="selectBodega" class="form-control">
	    					<option value="0">SELECCIONA UNA BODEGA</option>
	    					@foreach($arrayRetorno['listaBodegas'] as $value)
	    					<option value="{{$value->id}}">{{$value->descripcionBodega}} {{$value->numeroBodega}}</option>
	    					@endforeach
	    				</select>
	    			</div>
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
			           
				              <div class="card-body">
				              	<div class="row">
				              		<div class="col-lg-12">
				                		<div class="form-group">
			 								<input onkeyup="buscarProducto();" type="text" class="form-control" style="width:100%" id="buscadorProductos" placeholder="Escribe para buscar...">
										</div>
			                		</div>
			                	</div>
				               	<div class="row">
				               		<div class="col-lg-12" id="contenedorInventarioActual"></div>
				               	</div>
				              </div>
	            		</div>
	    			</div>
	    		</div>	



    	</div>
	</div>
</section>
<script type="text/javascript">
	function guardarRetiroInventario(){
		Swal.fire({
        title: 'Estás segur@ de retirar los productos seleccionados?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, deseo retirar!',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
			var idCliente = $("#idCliente").val();
			var idBodega = $("#selectBodega").val();
			if(idCliente == "" || idCliente == "0"){
				 presentarMensaje('error','Error',"Selecciona un cliente");
			}else if(idBodega == "" || idBodega == "0"){
				presentarMensaje('error','Error',"Selecciona una bodega");
			}else if(arrayProductosRetirar.length == 0){
				presentarMensaje('error','Error',"Selecciona al menos un producto");
			}else{
				var _token = document.getElementsByName('_token')[0].value;
		        var data = {
		        	tipoPeticion:2,
		        	idBodega:idBodega,
		        	idCliente:idCliente,
		        	arrayProductosRetirar:arrayProductosRetirar,
		            _token:_token
		        };
		        $.ajax({
		            url : '{{url("retiroinventario")}}',
		            type: 'post',
		            dataType: 'JSON',
		            data:data,
		            beforeSend: function(){
		               	$("#btnRetiroInventario").button('loading');
		            },
		            uploadProgress: function(event,position,total,percentComplete){

		            },
		            success: function(data){  
		              console.log(data);
		                if(data.validar==true){
		                	cargarInventarioActual();
		              		presentarMensaje('success','Correcto',data.mensaje);
		                }else{
		                    
		                    presentarMensaje('error','Error',data.mensaje);
		                }
		                $("#btnRetiroInventario").button('reset');
		                
		            },
		            complete: function(){

		            },
		            error: function(xhr, textStatus, errorThrown) {
		            	$("#btnRetiroInventario").button('reset');
		            	presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
		            }
		        }); 
	    	}
    	 }
      });
	}
	var arrayProductosRetirar = [];
	function seleccionarProductos(contadorProductos){
		$('#checkSeleccionarTodosProductos'+contadorProductos).prop('checked',false);


	    var checkboxes = document.getElementsByName('checkSeleccionar[]');
	    console.log(checkboxes)
	    arrayProductosRetirar = [];

	    checkboxes.forEach(res=>{
	      
	      if(res.checked == true){
	        arrayProductosRetirar.push(res.value);
	      }
	    });
	    if(arrayProductosRetirar.length > 0){
	    	$(".contenedorBotonGuardarRetiro").html('<button onclick="guardarRetiroInventario();" class="btn btn-danger btn-block"><i class="fa fa-save"></i> Retirar</button>');
	    }else{
	    	$(".contenedorBotonGuardarRetiro").html('');
	    }
	    console.log(arrayProductosRetirar);
	}

	function seleccionarTodosProductos(contadorProductos,idConfiguracionBodega,referenciaProducto){
	 	var checkbox = document.getElementById('checkSeleccionarTodosProductos'+contadorProductos);
	    if(checkbox.checked == true){
	      $('.'+idConfiguracionBodega+referenciaProducto).prop('checked',true);
	    }else{
	    	$('.'+idConfiguracionBodega+referenciaProducto).prop('checked',false);
	    }
	    var checkboxes = document.getElementsByName('checkSeleccionar[]');
	    arrayProductosRetirar = [];
	    checkboxes.forEach(res=>{
	      if(res.checked == true){
	        arrayProductosRetirar.push(res.value);
	      }
	    });
	    if(arrayProductosRetirar.length > 0){
	    	$(".contenedorBotonGuardarRetiro").html('<button onclick="guardarRetiroInventario();" class="btn btn-danger btn-block"><i class="fa fa-save"></i> Retirar</button>');
	    }else{
	    	$(".contenedorBotonGuardarRetiro").html('');
	    }
	    console.log(arrayProductosRetirar);
	}
</script>
<script type="text/javascript">
 // Write on keyup event of keyword input element
 	function buscarProducto(){

		 	var _this = $("#buscadorProductos");
		 	console.log(_this);
		 // Show only matching TR, hide rest of them
		 	$.each($("table"), function() {
		 		if($(this).find(".celdaFiltro").text().toLowerCase().indexOf($(_this).val().trim().toLowerCase()) === -1){
		 			$(this).hide();
		 		}else{
		 			$(this).show();
		 		}
		 			
		 	});
	}
</script>
<script type="text/javascript">
	function cargarInventarioActual(){
		var idCliente = $("#idCliente").val();
		
		var idBodega = $("#selectBodega").val();
		if(idCliente == "" || idCliente == "0"){
			console.log(idCliente)
			$("#contenedorInventarioActual").html("");
		}else if(idBodega == "" || idBodega == "0"){
			$("#contenedorInventarioActual").html("");
		}else{
			var _token = document.getElementsByName('_token')[0].value;
	        var data = {
	        	tipoPeticion:2,
	        	idBodega:idBodega,
	        	idCliente:idCliente,
	            _token:_token
	        };
	        $.ajax({
	            url : '{{url("cargarretiroinventario")}}',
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
	                	var listaProductos = data.listaProductos;
	                	var listaInventario = data.listaInventario;
	                	var tablaUbicacion = '';
	                	var contador = 1;
	                	var contadorProductos = 1;
	                	data.listaUbicaciones.forEach(resUbicacion=>{
	                		var listaProductoFiltro = listaProductos.filter(x=>x.idConfiguracionBodega === resUbicacion.idConfiguracionBodega);
	                		
	                		listaProductoFiltro.forEach(resProductos =>{
	                				
	                			
	                			var listaInventarioFiltro = listaInventario.filter(x=>x.idConfiguracionBodega === resUbicacion.idConfiguracionBodega && x.referenciaProducto === resProductos.referenciaProducto);

	                		
			                		
			                		var filaProductos = '';
			                		var filaInventario = '';
			                		
		                			listaInventarioFiltro.forEach(resInventario => {
		                				var checkBox = '<div class="form-group">'+
				                			'<div class="icheck-danger d-inline">'+
						                        '<input class="'+resUbicacion.idConfiguracionBodega+resProductos.referenciaProducto+'" value="'+resInventario.id+'" onchange="seleccionarProductos('+contadorProductos+');"  type="checkbox" name="checkSeleccionar[]" id="checkSeleccionar'+contador+'">'+
						                        '<label for="checkSeleccionar'+contador+'">'+
						                        	resInventario.referenciaProducto+
						                        '</label>'+
						                      '</div>'+
				                		'</div>';


				                		filaInventario = filaInventario + '<tr>'+
				                			'<td style="border:solid 1px black;">'+resInventario.fechaMovimiento+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.codigo+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.referenciaProducto+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.descripcionProducto+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.cajas+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.unidades+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.totalUnidades+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.codigoImportacion+'</td>'+
				                			'<td style="border:solid 1px black;">'+resInventario.comentario+'</td>'+
				                			'<td style="border:solid 1px black;">'+checkBox+'</td>'+
				                		'</tr>';
				                		contador++;
			                		});

			                		var checkBoxTodo = '<div class="form-group">'+
				                			'<div class="icheck-danger d-inline">'+
						                        '<input value="'+resUbicacion.idConfiguracionBodega+resProductos.referenciaProducto+'" onchange="seleccionarTodosProductos('+contadorProductos+','+resUbicacion.idConfiguracionBodega+',\''+resProductos.referenciaProducto+'\');"  type="checkbox" name="checkSeleccionarTodosProductos[]" id="checkSeleccionarTodosProductos'+contadorProductos+'">'+
						                        '<label for="checkSeleccionarTodosProductos'+contadorProductos+'">Todo'+
						                        	
						                        '</label>'+
						                      '</div>'+
				                		'</div>';
			                		
			                		filaProductos = filaProductos + '<tr>'+
			                			'<td class="celdaFiltro" style="border:solid 1px black;background-color:#BFC9FF;" colspan="5"><h4 style="font-weight:bold;color:black">'+resProductos.referenciaProducto+'</h4></td>'+
			                			'<td class="celdaFiltro" style="border:solid 1px black;background-color:#BFC9FF;" colspan="5"><h4 style="font-weight:bold;color:black">'+resProductos.descripcionProducto+'</h4></td>'+
			                		'</tr>'+
			                		'<tr>'+
	                					'<th style="border:solid 1px black;">Fecha</th>'+
	                					'<th style="border:solid 1px black;">Ubicación</th>'+
	                					'<th style="border:solid 1px black;">Referencia</th>'+
	                					'<th style="border:solid 1px black;">Descripción</th>'+
	                					'<th style="border:solid 1px black;">Cajas</th>'+
	                					'<th style="border:solid 1px black;">Unidades</th>'+
	                					'<th style="border:solid 1px black;">Total</th>'+
	                					'<th style="border:solid 1px black;">Código importación</th>'+
	                					'<th style="border:solid 1px black;">Comentario</th>'+
	                					'<th style="border:solid 1px black;">'+checkBoxTodo+'</th>'+
	                				'</tr>';


			                		tablaUbicacion = tablaUbicacion+'<div class="row"><div class="col-lg-12 table-responsive">'+
				                		'<table class="table table-bordered table-striped dataTable dtr-inline">'+
				                			'<thead>'+
					                			'<tr>'+
					                				'<td style="border:solid 1px black;text-align:center;background-color:#BFC9FF;" colspan="10"><h4 style="font-weight:bold;color:red">'+resUbicacion.codigo+'</h4></td>'+
					                			'</tr>'+
					                			filaProductos+
				                			'</thead>'+
				                			'<tbody>'+
				                				filaInventario+
				                			'</tbody>'+
				                		'</table>'+
			                		'</div></div>';

			                		contadorProductos++;
	                		});


	                	});
	                	$("#contenedorInventarioActual").html('<div class="contenedorBotonGuardarRetiro"></div>'+tablaUbicacion+'<div class="contenedorBotonGuardarRetiro"></div>');
	                	buscarProducto();
	                	/*var filas = '';
	                	var contador = 1;

	                	data.listaInventario.forEach(res=>{
	                		var checkBox = '<div class="form-group">'+
	                			'<div class="icheck-danger d-inline">'+
			                        '<input value="'+res.id+'" onchange="seleccionarProductos();"  type="checkbox" name="checkSeleccionar[]" id="checkSeleccionar'+contador+'">'+
			                        '<label for="checkSeleccionar'+contador+'">'+
			                        	res.referenciaProducto+
			                        '</label>'+
			                      '</div>'+
	                		'</div>';
	     
	                		filas = filas + '<tr>'+
	                			'<td>'+contador+'</td>'+
	                			'<td>'+res.fechaMovimiento+'</td>'+
	                			'<td>'+res.codigo+'</td>'+
	                			'<td>'+res.referenciaProducto+'</td>'+
	                			'<td>'+res.descripcionProducto+'</td>'+
	                			'<td>'+res.cajas+'</td>'+
	                			'<td>'+res.unidades+'</td>'+
	                			'<td>'+res.totalUnidades+'</td>'+
	                			'<td>'+checkBox+'</td>'+
	                		'</tr>';
	                		contador++;
	                	});
	                	var tabla = '';
	                	if(filas != ''){
	                		tabla = '<div class="contenedorBotonGuardarRetiro"></div><div class="row"><div class="col-lg-12"><table id="tablaInventario" class="table table-bordered table-striped dataTable dtr-inline">'+
	                			'<thead>'+
	                				'<tr>'+
	                					'<th>#</th>'+
	                					'<th>Fecha</th>'+
	                					'<th>Ubicación</th>'+
	                					'<th>Referencia</th>'+
	                					'<th>Descripción</th>'+
	                					'<th>Cajas</th>'+
	                					'<th>Unidades</th>'+
	                					'<th>Total</th>'+
	                					'<th>Seleccionar</th>'+
	                				'</tr>'+
	                			'</thead>'+
	                			'<tbody>'+
	                				
	                				filas+
	                			'</tbody>'+

	                		'</table></div></div><div class="contenedorBotonGuardarRetiro"></div>';
	                		
	                	}
	                	$("#contenedorInventarioActual").html(tabla);
	                	buscarProducto();*/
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
	}
</script>
<script type="text/javascript">
	var listaClientes = @json($arrayRetorno['listaClientes']);
	function seleccionarCliente(){
		var idCliente = $('#selectClientes').val();
		if(idCliente == "" || idCliente == "0"){
			$("#idCliente").val("");
			$("#cliente").val("");
			$("#contenedorInventarioActual").html("");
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
			cargarInventarioActual();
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

@section('titulo','Retiro | Inventario')