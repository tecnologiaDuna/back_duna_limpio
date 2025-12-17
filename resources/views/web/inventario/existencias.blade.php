 @extends('layouts.layout')

 @section('content')
@csrf

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Existencias Inventario</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Existencias Inventario</li>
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
					      <h3 class="card-title">Listado de existencias</h3>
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
			               		<div class="col-lg-12" id="contenedorExistencias"></div>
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
		 	$.each($("table tbody tr"), function() {
		 	//	console.log($(this).find(".celdaFiltro"))
		
		 		if($(this).find(".celdaFiltro").text().toLowerCase().indexOf($(_this).val().trim().toLowerCase()) === -1){
		 			$(this).hide();
		 		}
		 		else{
		 			$(this).show();
		 		}
		 	});
	}
</script>
<script type="text/javascript">
	var listaProductos = [];
	var listaExistencias = [];
	function cargarExistencias(){
		var idCliente = $("#idCliente").val();
		if(idCliente == "" || idCliente == "0"){
			$("#contenedorExistencias").html('');
		}else{
			var _token = document.getElementsByName('_token')[0].value;
	        $.ajax({
	            url : '{{url("existencias")}}/'+idCliente,
	            type: 'get',
	            dataType: 'JSON',
	            beforeSend: function(){
	                cargando('contenedorExistencias','Cargando...');
	            },
	            uploadProgress: function(event,position,total,percentComplete){

	            },
	            success: function(data){  
	              console.log(data);
	                if(data.validar==true){
	                	listaProductos = data.listaProductos;
	                	listaExistencias = data.listaExistencias;
	                	var filaProductos = '';
	                	listaProductos.forEach(resProducto=>{


	                		var listaExistenciasFiltro = listaExistencias.filter(x=>x.referenciaProducto == resProducto.referenciaProducto);
	                		var primeraFilaExistencia = '';
	                		var filasExistencia = '';
	                		var contador = 0;
	                		var rowSpan = 1;
	                		var totalCajas = 0;
	                		var totalUnidades = 0;
	                		var totalExistenciasFiltro = listaExistenciasFiltro.length;
	                		listaExistenciasFiltro.forEach(resExistencias=>{
	                			if(contador == 0){
	                				primeraFilaExistencia = '<td  class="celdaFiltro" style="display:none;">'+resProducto.referenciaProducto+'</td>'+
	                				'<td  class="celdaFiltro" style="display:none;">'+resProducto.descripcionProducto+'</td>'+
	                				'<td>'+resExistencias.nombres+'</td>'+
	                				'<td style="font-weight:bold;">'+resExistencias.codigo+'</td>'+
	                				'<td>'+resExistencias.codigoImportacion+'</td>'+
	                				'<td>'+resExistencias.comentario+'</td>'+
	                				'<td>'+resExistencias.fechaMovimiento+'</td>'+
	                				'<td style="text-align:right">'+resExistencias.cajas+'</td>'+
		                			'<td style="text-align:right">'+resExistencias.unidadesCaja+'</td>'+
		                			'<td style="text-align:right">'+resExistencias.totalUnidades+'</td>';
	                			}else{
	                				filasExistencia = filasExistencia+'<tr>'+
	                					 '<td class="celdaFiltro" style="display:none;">'+resProducto.referenciaProducto+'</td>'+
	                					'<td class="celdaFiltro" style="display:none;">'+resProducto.descripcionProducto+'</td>'+
	                					'<td>'+resExistencias.nombres+'</td>'+
		                				'<td style="font-weight:bold;">'+resExistencias.codigo+'</td>'+
		                				'<td>'+resExistencias.codigoImportacion+'</td>'+
		                				'<td>'+resExistencias.comentario+'</td>'+
		                				'<td>'+resExistencias.fechaMovimiento+'</td>'+
		                				'<td style="text-align:right">'+resExistencias.cajas+'</td>'+
		                				'<td style="text-align:right">'+resExistencias.unidadesCaja+'</td>'+
		                				'<td style="text-align:right">'+resExistencias.totalUnidades+'</td>'+
	                				'</tr>';
	                				rowSpan++;
	                			}
	                			totalCajas = totalCajas + parseFloat(resExistencias.cajas);
	                			totalUnidades = totalUnidades + parseFloat(resExistencias.totalUnidades);

	                			contador++;
	                		});
	                		var filaTotales = '';
	                		if(totalExistenciasFiltro == contador){
	                			filaTotales = '<tr>'+
	                				'<td  class="celdaFiltro" style="display:none;">'+resProducto.referenciaProducto+'</td>'+
	                				'<td  class="celdaFiltro" style="display:none;">'+resProducto.descripcionProducto+'</td>'+
		                			'<td  colspan="7" style="font-weight:bold;text-align:center;background-color:#28a745;color:white;">TOTAL</td>'+
		                			'<td style="font-weight:bold;text-align:right;background-color:#28a745;color:white;">'+totalCajas+'</td>'+
		                			'<td style="font-weight:bold;text-align:right;background-color:#28a745;color:white;"></td>'+
		                			'<td style="font-weight:bold;text-align:right;background-color:#28a745;color:white;">'+totalUnidades+'</td>'+
		                		'</tr>';
	                		}


	                		filaProductos = filaProductos + '<tr>'+
	                			'<td class="celdaFiltro" style="vertical-align:middle;" rowspan="'+rowSpan+'">'+resProducto.referenciaProducto+'</td>'+
	                			'<td class="celdaFiltro" style="vertical-align:middle;" rowspan="'+rowSpan+'">'+resProducto.descripcionProducto+'</td>'+
	                			primeraFilaExistencia+
	                		'</tr>'+filasExistencia+filaTotales;
	                		
	                		console.log(listaExistenciasFiltro)
	                		


	                	});


	                	
	                		var tabla = '<div  class="table-responsive">'+
	                			'<table style="border:solid 1px black" class="table table-bordered table-striped dataTable dtr-inline">'+
	                				'<thead>'+
	                					'<tr>'+
	                						'<td style="font-weight:bold;color:#616161;">REFERENCIA</td>'+
	                						'<td style="font-weight:bold;color:#616161;">DESCRIPCIÓN</td>'+
	                						'<td style="font-weight:bold;color:#616161;">USUARIO</td>'+
	                						'<td style="font-weight:bold;color:#616161;">UBICACIÓN</td>'+
	                						'<td style="font-weight:bold;color:#616161;">CÓDIGO IMPORTACIÓN</td>'+
			                				'<td style="font-weight:bold;color:#616161;">COMENTARIO</td>'+
			                				'<td style="font-weight:bold;color:#616161;">FECHA MOVIMIENTO</td>'+
			                				'<td style="font-weight:bold;color:#616161;">CAJAS</td>'+
			                				'<td style="font-weight:bold;color:#616161;">UNIDADES CAJA</td>'+
			                				'<td style="font-weight:bold;color:#616161;">TOTAL UNIDADES</td>'+
			                			'</tr>'+
	                				'</thead>'+
	                				'<tbody>'+
	                					
		                				filaProductos+
		                			'</tbody>'+
	                			'</table>'+
	                		'</div>';


	                	$("#contenedorExistencias").html(tabla);
	                }else{
	                    $("#contenedorExistencias").html('<div class="alert alert-danger alert-dismissible">'+
			                  '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'+
			                  '<h5><i class="icon fas fa-ban"></i> Error!</h5>'+
			                  data.mensaje+
			                '</div>');
	                }
	                
	            },
	            complete: function(){

	            },
	            error: function(xhr, textStatus, errorThrown) {
	                 $("#contenedorExistencias").html('<div class="alert alert-danger alert-dismissible">'+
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
			$("#contenedorExistencias").html("");
		}else{
			var listaClienteFiltro = listaClientes.filter(x=>x.id.toString() === idCliente);
			var razonSocial = "";
			if(listaClienteFiltro.length > 0){
				razonSocial = listaClienteFiltro[0].razonSocial;
			}
			$("#idCliente").val(idCliente);
			$("#cliente").val(razonSocial);
			cargarExistencias();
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

@section('titulo','Existencias | Inventario')