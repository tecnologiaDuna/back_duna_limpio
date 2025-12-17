 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Movimientos Inventario</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Movimientos Inventario</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
	<div class="card card-success">
		<div class="card-header">
	      <h3 class="card-title">Formulario Movimientos</h3>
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
						

	    			</div>
	    		</div>
	    		<div class="col-lg-6">
	    			<div class="form-group">
	    				<label for="cliente">Razón social</label>
						<input disabled="" value="" step="1" type="text" class="form-control" name="cliente" id="cliente">
    					<input value="" step="1" type="hidden" class="form-control" name="idCliente" id="idCliente">
	    			</div>
	    		</div>
    		</div>
    		<div class="row">
	    		<div class="col-lg-12">
    				<div class="card card-primary">
    					<div class="card-header">
					      <h3 class="card-title">Listado de movimientos</h3>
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
			               		<div class="col-lg-12" id="contenedorMovimientos"></div>
			               	</div>
			              </div>
            		</div>
	    		</div>
	    	</div>	
	    </div>
	</div>
</section>
<script type="text/javascript">
 // Write on keyup event of keyword input element
 	function buscarProducto(){

		 	var _this = $("#buscadorProductos");
		 	console.log(_this);
		 // Show only matching TR, hide rest of them
		 	$.each($("table"), function() {
		 		if($(this).text().toLowerCase().indexOf($(_this).val().trim().toLowerCase()) === -1)
		 			$(this).hide();
		 		else
		 			$(this).show();
		 	});
	}
</script>
<script type="text/javascript">
	function cargarMovimientos(){
		var idCliente = $("#idCliente").val();
		if(idCliente == "" || idCliente == "0"){
			$("#contenedorMovimientos").html('');
		}else{
			var _token = document.getElementsByName('_token')[0].value;
/*	        var data = {
	        	tipoPeticion:2,
	        	idCliente:idCliente,
	            _token:_token
	        };*/
	        $.ajax({
	            url : '{{url("movimientos")}}/'+idCliente,
	            type: 'get',
	            dataType: 'JSON',
	         //   data:data,
	            beforeSend: function(){
	                cargando('contenedorMovimientos','Cargando...');
	            },
	            uploadProgress: function(event,position,total,percentComplete){

	            },
	            success: function(data){  
	              console.log(data);
	                if(data.validar==true){
	                	var listaProductos = data.listaProductos;
	                	var listaMovimientos = data.listaMovimientos.sort((a,b) =>Date.parse(b.fechaMovimiento) - Date.parse(a.fechaMovimiento));

	                	var filaProductos = '';
	                	var tabla = '';
	                	listaProductos.forEach(resProducto=>{
	                		

	                		var listaMovimientosFiltro = listaMovimientos.filter(x=>x.referenciaProducto === resProducto.referenciaProducto);
	                		var filaMovimientos = '';
	                		var unidadesDiponibles = 0;
	                		var cajasDisponibles = 0;
	                		var unidadesIngreso = 0;
	                		var unidadesRetiro = 0;
	                		var cajasIngreso = 0;
	                		var cajasRetiro = 0;
	                		var contador = 0;


	                		listaMovimientosFiltro.forEach(resMovimiento=>{
	                			var styleTd = 'style="background-color:#E1FFDE"';
	                			if(resMovimiento.identificadorTipoMovimiento == 1){
	                				cajasIngreso = cajasIngreso + parseFloat(resMovimiento.cajas);
	                				unidadesIngreso = unidadesIngreso + parseFloat(resMovimiento.totalUnidades);
	                			}else{
	                				styleTd = 'style="background-color:#FFDEDE"';
	                				cajasRetiro = cajasRetiro + parseFloat(resMovimiento.cajas);
	                				unidadesRetiro = unidadesRetiro + parseFloat(resMovimiento.totalUnidades);
	                			}

	                			filaMovimientos = filaMovimientos + '<tr>'+
	                				'<td '+styleTd+'>'+resMovimiento.nombres+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.codigo+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.cajas+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.unidades+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.totalUnidades+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.descripcionTipoMovimiento+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.fechaMovimiento+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.codigoImportacion+'</td>'+
	                				'<td '+styleTd+'>'+resMovimiento.comentario+'</td>'+
	                			'</tr>';
	                			contador++;
	                		});


	                		var cajasDisponibles = cajasIngreso - cajasRetiro;
	                		var unidadesDisponibles = unidadesIngreso - unidadesRetiro;
	                		filaProductos = '<tr>'+
	                			'<td style="font-weight:bold;" colspan="2">Referencia</td>'+
	                			'<td style="font-weight:bold;"  colspan="3">'+resProducto.referenciaProducto+'</td>'+
	                			'<td style="font-weight:bold;" colspan="2">Cajas disponibles</td>'+
	                			'<td style="font-weight:bold;" colspan="2">'+cajasDisponibles+'</td>'+
	                		'</tr>'+
	                		'<tr>'+
	                			'<td style="font-weight:bold;"  colspan="2">Descripción</td>'+
	                			'<td style="font-weight:bold;"  colspan="3">'+resProducto.descripcionProducto+'</td>'+
	                			'<td style="font-weight:bold;" colspan="2">Unidades disponibles</td>'+
	                			'<td style="font-weight:bold;" colspan="2">'+unidadesDisponibles+'</td>'+
	                		'</tr>';





	                		tabla = tabla+'<div  class="table-responsive">'+
	                			'<table style="border:solid 1px black" class="table table-bordered table-striped dataTable dtr-inline">'+
	                				'<tbody>'+
	                					filaProductos+
	                					'<tr>'+
	                						'<td style="font-weight:bold;color:#616161;">USUARIO</td>'+
	                						'<td style="font-weight:bold;color:#616161;">UBICACIÓN</td>'+
			                				'<td style="font-weight:bold;color:#616161;">CAJAS</td>'+
			                				'<td style="font-weight:bold;color:#616161;">UNIDADES POR CAJA</td>'+
			                				'<td style="font-weight:bold;color:#616161;">TOTAL UNIDADES</td>'+
			                				'<td style="font-weight:bold;color:#616161;">TIPO DE MOVIMIENTO</td>'+
			                				'<td style="font-weight:bold;color:#616161;">FECHA MOVIMIENTO</td>'+
			                				'<td style="font-weight:bold;color:#616161;">CÓDIGO IMPORTACIÓN</td>'+
			                				'<td style="font-weight:bold;color:#616161;">COMENTARIO</td>'+
			                			'</tr>'+
		                				filaMovimientos+
		                			'</tbody>'+
	                			'</table>'+
	                		'</div>';


	                	});

	                	
	                	if(filaProductos != ""){
	                		
	                	}
	                	$("#contenedorMovimientos").html(tabla);
	                }else{
	                    $("#contenedorMovimientos").html('<div class="alert alert-danger alert-dismissible">'+
			                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
			                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
			                  data.mensaje+
			                '</div>');
	                }
	                
	            },
	            complete: function(){

	            },
	            error: function(xhr, textStatus, errorThrown) {
	                 $("#contenedorMovimientos").html('<div class="alert alert-danger alert-dismissible">'+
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
			$("#contenedorMovimientos").html("");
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
			cargarMovimientos();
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

@section('titulo','Movimientos | Inventario')