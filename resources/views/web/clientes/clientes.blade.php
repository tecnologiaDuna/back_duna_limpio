 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Clientes</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Clientes</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <div class="card card-success">
    <div class="card-header">
      <h3 class="card-title">Formulario clientes</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
    	<div class="row">
      		 <div class="col-lg-6">
      		 	<div class="form-group">
      		 		<label>Nit</label>
          			<input id="nit" class="form-control form-control-sm" type="text" placeholder="Ej: 1234567890">
      		 	</div>          	
	            <div class="form-group">
	              <label>Razón Social</label>
	              <input id="razonSocial" class="form-control form-control-sm" type="text" placeholder="Ej: Cliente 1">
	            </div>
	          	<div class="form-group">
	          		<label>Dirección</label>
	          		<input id="direccion" class="form-control form-control-sm" type="text" placeholder="Ej: Calle 1">
	          	</div>
	          	<div class="form-group">
	          		<label>Teléfono</label>
	          		<input id="telefono" class="form-control form-control-sm" type="tel" placeholder="Ej: 09999999999">
	          	</div>
          	</div>
          	<div class="col-lg-6">
          		
          		<div class="row">
          			@foreach($arrayRetorno['listaNiveles'] as $key=>$value)
          			<div class="col-lg-6">
          				<div class="form-group">
		      		 		<label>Precio {{$value->descripcionNivel}}</label>
		      		 		@if($value->id == 7)
		      		 			<input id="precioNivel{{$value->numeroNivel}}" name="precioNivel[]" class="form-control form-control-sm" type="money" value="1400" placeholder="Ej: 1200">
		      		 		@else 	
		      		 			<input value="1200" id="precioNivel{{$value->numeroNivel}}" name="precioNivel[]" class="form-control form-control-sm" type="money" placeholder="Ej: 1200">
		      		 		@endif
		          			
		      		 	</div>  
          			</div>
	      		 	@endforeach
          		</div>
          			
          		
          	</div>
      	</div>
    </div>
    <div class="card-footer">
      <button onclick="guardarCliente();" id="btnGuardarCliente" data-loading-text="Guardando..." class="btn btn-success btn-block"><i class="fa fa-save"></i> Guardar</button>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Listado de clientes</h3>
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


<script type="text/javascript">
	function limpiarFormularioIngresarCliente(){
		document.getElementById('nit').value = "";
    	document.getElementById('razonSocial').value = "";
        document.getElementById('direccion').value = "";
        document.getElementById('telefono').value = "";
        listaNiveles.forEach(res=>{
        	var precio = "1200";
     		if(res.numeroNivel == 7){
     			precio = "1400";
     		}
     		$("#precioNivel"+res.numeroNivel).val(precio);
        		        		
        });
	}


	var listaNiveles = @json($arrayRetorno['listaNiveles']);
	function guardarCliente(){
		var nit = document.getElementById('nit').value;
    	var razonSocial = document.getElementById('razonSocial').value;
        var direccion = document.getElementById('direccion').value;
        var telefono = document.getElementById('telefono').value;

        
        
        	

        if(nit == null || nit == ""){
             presentarMensaje('error','Error','Ingresa el nit del cliente');
        }else if(razonSocial == null || razonSocial == ""){
            presentarMensaje('error','Error','Ingresa la Razón Social');
        }else if(direccion == null || direccion == ""){
            presentarMensaje('error','Error','Ingresa la dirección');
        }else  if(telefono == null || telefono == ""){
            presentarMensaje('error','Error','Ingresa el teléfono');
        }else{
        	var arrayPrecioCliente = [];
        	var validarPrecioNiveles = true;
        	listaNiveles.forEach(res=>{
	        	var precioNivel = $("#precioNivel"+res.numeroNivel).val();
	        	if(precioNivel != ""){
	        		var obj = {
		        		...res,
		        		precioNivel:precioNivel

		        	};
		        	arrayPrecioCliente.push(obj);
	        	}	        		
	        });
	        if(arrayPrecioCliente.length != listaNiveles.length){
	        	presentarMensaje('error','Error',"Debes ingresar el precio de todos los niveles");
	        }else{
	            var _token = document.getElementsByName('_token')[0].value;
	            var data = {
	            	tipoPeticion:2,
		            nit:nit,
	              	razonSocial:razonSocial,
		            direccion:direccion,
		            telefono:telefono,
		            arrayPrecioCliente:arrayPrecioCliente,
		            _token:_token
	            };
	            $.ajax({
	                url : '{{url("clientes")}}',
	                type: 'post',
	                dataType: 'JSON',
	                data:data,
	                beforeSend: function(){
	                    $("#btnGuardarCliente").button('loading');
	                },
	                uploadProgress: function(event,position,total,percentComplete){

	                },
	                success: function(data){  
	                  console.log(data);
	                    if(data.validar==true){
	                    	presentarMensaje('success','Correcto',data.mensaje);
	                    	limpiarFormularioIngresarCliente();
					        obtenerClientes();
					        
	                    }else{
	                        presentarMensaje('error','Error',data.mensaje);
	                    }
	                     $("#btnGuardarCliente").button('reset');
	                },
	                complete: function(){

	                },
	                error: function(xhr, textStatus, errorThrown) {
	                    $("#btnGuardarCliente").button('reset');
	                    presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
	                }
	            }); 
	        }
        }
	}

	$(document).ready(function(){
		obtenerClientes();
	});

	var arrayClientes = [];
	var listaPrecioClientes = [];
	function obtenerClientes(){
		
        var _token = document.getElementsByName('_token')[0].value;
        var data = {
        	tipoPeticion:2,
            _token:_token
        };
        $.ajax({
            url : '{{url("obtenerclientes")}}',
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
                	arrayClientes = [];
                	listaPrecioClientes  = data.listaPrecioCliente;
                	data.listaClientes.forEach(function(res, index, array){
                		var precioClientes = '';
                		var listaPrecioClientesFiltro = listaPrecioClientes.filter(x=>x.idCliente === res.id);
                		listaPrecioClientesFiltro.forEach(resPrecioCliente=>{
                			precioClientes = precioClientes+'<li>'+resPrecioCliente.descripcionNivel+'=>$'+resPrecioCliente.precioTarifa+'</li>';
                		});
                		var tablaPrecios = '';
                		if(precioClientes != ''){
                			tablaPrecios = '<ul>'+precioClientes+'</ul>';
                		}



                		var botonModificar = '<button data-toggle="modal" data-target="#modalModificarBodega" onclick="presentarModalModificarBodega('+res.id+','+index+');" class="btn btn-primary btn-block"><i class="fa fa-pencil"></i> Modificar</button>';
                		var botonEliminar = '<button data-loading-text="Eliminando..." id="btnEliminarBodega'+index+'" onclick="eliminarBodega('+res.id+','+index+');" class="btn btn-danger btn-block"><i class="fa fa-trash"></i> Eliminar</button>';
                		var opciones = botonModificar + botonEliminar;
                		var obj = {
                			i:(index+1),
                			...res,
                			tablaPrecios:tablaPrecios,
                			opciones:opciones
                		};
                		arrayClientes.push(obj);
                	});

                	$("#contenedorTabla").html('<div class="table-responsive col-lg-12"><table id="tablaClientes" class="table"></table></div>');

                    $('#tablaClientes').DataTable({
                        destroy: true,
                        order: [],
                        data: arrayClientes,
                        'createdRow': function( row, data, dataIndex ) {
                            $(row).attr('id', 'filaCliente'+dataIndex);
                            if(data.estado == false){
                                $(row).attr('style', 'background-color: #FFBBBB;');
                            }
                        },
                        'columnDefs': [
                             {
                                'targets': 2,
                                'createdCell':  function (td, cellData, rowData, row, col) {
                                   $(td).attr('id', 'razonSocial'+row); 
                                }
                             },
/*                             {
                                'targets': 4,
                                'createdCell':  function (td, cellData, rowData, row, col) {
                                   $(td).attr('class', 'text-center');
                                }
                             }*/
                        ],
                        columns: [
                        	{
                        		title:'#',
                        		data:'i'
                        	},
                            {
                                title: 'Nit',
                                data: 'nit',
                            },
                            {
                                title: 'Razón Social',
                                data: 'razonSocial',
                            },
                            {
                                title: 'Dirección',
                                data: 'direccion',
                            },
                            {
                                title: 'Teléfono',
                                data: 'telefono',

                            },
                            {
                                title: 'Precios',
                                data: 'tablaPrecios',
                                class: 'text-center',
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

@section('titulo','Clientes | Registro')