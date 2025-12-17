 @extends('layouts.layout')

 @section('content')
@csrf
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Configurar bodega</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{url('/')}}">Inicio</a></li>
          <li class="breadcrumb-item active">Configurar bodega</li>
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
              <input value="{{$arrayRetorno['listaBodega']->descripcionBodega}} {{$arrayRetorno['listaBodega']->numeroBodega}}" id="nombreBodega" disabled="" class="form-control form-control-sm" type="text" placeholder="Ej: Bodega 1">
            </div>
            <div class="col-lg-4">
              <label>Filas</label>
              <input value="{{$arrayRetorno['listaBodega']->filas}}" disabled="" id="filas" class="form-control form-control-sm" type="number" placeholder="Ej: 30">
            </div>
            <div class="col-lg-4">
              <label>Columnas: {{$arrayRetorno['listaBodega']->columnas}}</label>
              <input value="{{$arrayRetorno['listaBodega']->columnas}}" disabled="" id="columnas" class="form-control form-control-sm" type="number" placeholder="Ej: 14">
            </div>
        </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Plano de la bodega</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div id="contenedorBtnAnadir" class="col-lg-4">

        </div>
        <div id="contenedorBtnEliminar"  class="col-lg-4">

        </div>
         <div id="contenedorBotonProduccion" class="col-lg-4">
          
        </div>
      </div>
       <br>

      <br>
      <div class="row" id="contenedorTablaBodega">


      </div> 
    </div>
   </div>
</section>
<div class="modal fade" id="modalAnadir">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Añadir elemento</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="form-group col-lg-12">
              <label>Selecciona el elemento</label>
              <select onchange="cargarFormulario();" class="form-control" id="selectBodegaElemento">
                <option value="0">SELECCIONA UN ELEMENTO</option>
                @foreach($arrayRetorno['listaBodegaElemento'] as $value)
                  <option value="{{$value->identificadorElemento}}">{{$value->descripcionElemento}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="row">
            <div id="contenedorFormulario" class="col-12">
              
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
  function pasarBodegaProduccion(){
    Swal.fire({
        title: 'Estás segur@ de pasar a producción la bodega?',
        text: "No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, deseo pasar a producción!',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          var _token = document.getElementsByName('_token')[0].value;
          var data = {
            tipoPeticion:2,
            idBodega:idBodega,
            _token:_token
          };
          $.ajax({
              url : '{{url("pasarbodegaproduccion")}}',
              type: 'post',
              dataType: 'JSON',
              data:data,
              beforeSend: function(){
                  $("#btnProduccion").button('loading');
              },
              uploadProgress: function(event,position,total,percentComplete){

              },
              success: function(data){  
                console.log(data);
                  if(data.validar==true){
                      presentarMensaje('success','Correcto',data.mensaje);
                      obtenerBodegaConfiguracion();
                  }else{
                      presentarMensaje('error','Error',data.mensaje);
                  }
                   $("#btnProduccion").button('reset');
              },
              complete: function(){

              },
              error: function(xhr, textStatus, errorThrown) {
                  $("#btnProduccion").button('reset');
                  presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
              }
          }); 
          
        }
      });
  }

  function eliminarElementoBodega(){
    Swal.fire({
        title: 'Estás segur@ de eliminar las celdas seleccionadas?',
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
            arrayCeldasEliminar:arrayCeldasEliminar,
            _token:_token
          };
          $.ajax({
              url : '{{url("bodegaconfiguracion")}}/'+idBodega,
              type: 'put',
              dataType: 'JSON',
              data:data,
              beforeSend: function(){
                  $("#btnEliminar").button('loading');
              },
              uploadProgress: function(event,position,total,percentComplete){

              },
              success: function(data){  
                console.log(data);
                  if(data.validar==true){
                      presentarMensaje('success','Correcto',data.mensaje);
                      obtenerBodegaConfiguracion();
                      $("#btnAnadir").attr("disabled","");  
                      $("#btnEliminar").attr("disabled","");  
                  }else{
                      presentarMensaje('error','Error',data.mensaje);
                  }
                   $("#btnEliminar").button('reset');
              },
              complete: function(){

              },
              error: function(xhr, textStatus, errorThrown) {
                  $("#btnEliminar").button('reset');
                  presentarMensaje('error','Error',xhr.status+': '+xhr.statusText);
              }
          }); 
          
        }
      });
  }


  var arrayCeldasEliminar = [];
  function seleccionarCeldaEliminar(){
    var checkboxes = document.getElementsByName('celdaUtilizada[]');

    arrayCeldasEliminar = [];
    checkboxes.forEach(res=>{
      if(res.checked == true){
        arrayCeldasEliminar.push(res.value);
      }
    });
    if(arrayCeldasEliminar.length > 0){
      arrayCeldasGuardar = [];
      $("input[name*='celdas[]']").prop("checked",false);
      $("input[name*='celdas[]']").attr("disabled","");
      $(".pintarCelda").removeAttr("class");

      $("#btnAnadir").attr("disabled","");  
      $("#btnEliminar").removeAttr("disabled");
    }else{
      $("input[name*='celdas[]']").removeAttr("disabled");
      $("#btnEliminar").attr("disabled","");
    }
    console.log(arrayCeldasEliminar);
  }
</script>
<script type="text/javascript">
  function guardarBodegaElemento(){
    var _token = document.getElementsByName('_token')[0].value;
    var identificadorElemento = document.getElementById('selectBodegaElemento').value;
    if(identificadorElemento == "0"){
      presentarMensaje('error','Error','Selecciona un elemento');
    }else{
      var validarSeleccion = true;
      var mensajeValidarSeleccion = "";
       var idPasillo = document.getElementById('selectPasillo').value;
       if(idPasillo == "" || idPasillo == "0"){
        validarSeleccion = false;
        mensajeValidarSeleccion = "Selecciona un pasillo";
       }
       var data = {
        tipoPeticion:2,
        idBodega:idBodega,
        idPasillo:idPasillo,
        identificadorElemento:identificadorElemento,
        arrayCeldasGuardar:arrayCeldasGuardar,
        _token:_token
      };

      if(identificadorElemento == "2"){
        var idPasillo = document.getElementById('selectPasillo').value;
        var idBloque = document.getElementById('selectBloques').value;
        var idModulo = document.getElementById('selectModulos').value;
        if(idPasillo == "" || idPasillo == "0"){
          validarSeleccion = false;
          mensajeValidarSeleccion = "Selecciona un pasillo";
        }else if(idBloque == "" || idBloque == "0"){
            validarSeleccion = false;
            mensajeValidarSeleccion = "Selecciona un bloque";
        }else if(idModulo == "" || idModulo == "0"){
          validarSeleccion = false;
          mensajeValidarSeleccion = "Selecciona un módulo";
        }
         var data = {
          tipoPeticion:2,
          idBodega:idBodega,
          idPasillo:idPasillo,
          idBloque:idBloque,
          idModulo:idModulo,
          identificadorElemento:identificadorElemento,
          arrayCeldasGuardar:arrayCeldasGuardar,
          _token:_token
        };
      }
      if(validarSeleccion == false){
        presentarMensaje('error','Error',mensajeValidarSeleccion);
      }else{
        $.ajax({
            url : '{{url("bodegaconfiguracion")}}',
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
                  $("#modalAnadir").modal('hide');
                  $("#contenedorFormulario").html('');
                  $("#selectBodegaElemento").prop('selectedIndex',0);
                  obtenerBodegaConfiguracion();
                  presentarMensaje('success','Correcto',data.mensaje);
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
    }
  }
  function cargarFormulario(){
    var identificadorElemento = document.getElementById("selectBodegaElemento").value;
    if(identificadorElemento == "0"){
      $("#contenedorFormulario").html('');
    }else{
      $("#contenedorFormulario").html('');
      var listaPasillos = @json($arrayRetorno['listaPasillos']);
      var optionPasillos = '<option value="0">SELECCIONA UN PASILLO</option>';
      listaPasillos.forEach(res=>{
        optionPasillos = optionPasillos + '<option value="'+res.id+'">'+res.descripcionPasillo+'</option>';
      });
      var selectPasillos = '<select id="selectPasillo" class="form-control">'+optionPasillos+'</select>';
      if(identificadorElemento == "1"){
        var formulario = '<div class="form-group">'+
          selectPasillos+
        '</div>'+
        '<button onclick="guardarBodegaElemento();" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Guardar</button>';
        $("#contenedorFormulario").html(formulario);
      }else if(identificadorElemento == "2"){
        
        var listaBloques = @json($arrayRetorno['listaBloques']);
        var listaModulos = @json($arrayRetorno['listaModulos']);
       
        var optionBloques = '<option value="0">SELECCIONA UN BLOQUE</option>';
        listaBloques.forEach(res=>{
          optionBloques = optionBloques + '<option value="'+res.id+'">'+res.descripcionBloque+'</option>';
        });
        var selectBloques = '<select id="selectBloques" class="form-control">'+optionBloques+'</select>';

        var optionModulos = '<option value="0">SELECCIONA MÓDULO INICIAL</option>';
        listaModulos.forEach(res=>{
          optionModulos = optionModulos + '<option value="'+res.id+'">'+res.descripcionModulo+'</option>';
        });
        var selectModulos = '<select id="selectModulos" class="form-control">'+optionModulos+'</select>';


        var formulario = '<div class="form-group">'+
          selectPasillos+
        '</div>'+
        '<div class="form-group">'+
          selectBloques+
        '</div>'+
        '<div class="form-group">'+
          selectModulos+
        '</div>'+
        '<button onclick="guardarBodegaElemento();" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Guardar</button>';
        $("#contenedorFormulario").html(formulario);
      }else{
        this.presentarMensaje("error","Error","Selecciona un elemento válido");
      }
    }
  }
</script>
<script type="text/javascript">
  $(document).ready(function(){
    obtenerBodegaConfiguracion();
  });
  var arrayCeldasGuardar = [];
  function seleccionarCelda(){
    var checkboxes = document.getElementsByName('celdas[]');
    $(".pintarCelda").removeAttr("class");
    console.log(checkboxes)
    arrayCeldasGuardar = [];

    checkboxes.forEach(res=>{
      
      if(res.checked == true){
        $("#idCelda"+res.value).attr('class','pintarCelda');
        arrayCeldasGuardar.push(res.value);
      }
    });
    if(arrayCeldasGuardar.length > 0){
      arrayCeldasEliminar = [];
      $("input[name*='celdaUtilizada[]']").prop("checked",false);
      $("input[name*='celdaUtilizada[]']").attr("disabled","");
      $("#btnAnadir").removeAttr("disabled");
      $("#btnEliminar").attr("disabled","");
    }else{
      $("input[name*='celdaUtilizada[]']").removeAttr("disabled");
      $("#btnAnadir").attr("disabled","");
    }
    
    console.log(arrayCeldasGuardar);
  }



  var idBodega = {{$arrayRetorno['listaBodega']->id;}}

  var arrayBodega = [];
  function obtenerBodegaConfiguracion(){
    arrayBodega = [];
    var _token = document.getElementsByName('_token')[0].value;
    var data = {
      tipoPeticion:2,
      idBodega:idBodega,
      _token:_token
    };
    $.ajax({
        url : '{{url("obtenerbodegaconfiguracion")}}',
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
              arrayBodega =  data.listaBodegaCelda;
              var listaConfiguracionBodega = data.listaConfiguracionBodega;
             
              var filas = '';
              var contadorFilas = 0;
              arrayBodega.forEach(resFila=>{
                var celdas = '';
                resFila.celdas.forEach(resCelda=>{
                  if(resCelda.idBodegaElemento == null){
                    celdas = celdas + '<td id="idCelda'+resCelda.id+'" style="border:solid 1px black;height: 50px;width:50px;text-align: center;">'+
                        '<input onchange="seleccionarCelda();" style="cursor:pointer;" type="checkbox" id="celda'+resCelda.id+'" name="celdas[]" value="'+resCelda.id+'" />'+
                        '<label style="cursor:pointer;" for="celda'+resCelda.id+'">'+resFila.fila+':'+resCelda.columna+'</label>'+
                    '</td>';
                  }else{
                    var listaConfiguracionBodegaFiltro = listaConfiguracionBodega.filter(x=>x.idBodegaCelda === resCelda.id);
                  
                    if(listaConfiguracionBodegaFiltro.length > 0){
                      if(listaConfiguracionBodegaFiltro[0].idBloque != null){
                        var detalleModulo = 'P'+listaConfiguracionBodegaFiltro[0].numeroPasillo+'B'+listaConfiguracionBodegaFiltro[0].letraBloque+'M'+listaConfiguracionBodegaFiltro[0].letraModulo;

                        celdas = celdas + '<td id="idCeldaUtilizada'+resCelda.id+'" style="height: 50px;width:50px;text-align: center;background-color:'+resCelda.colorFondo+';color:'+resCelda.colorLetra+'">'+
                        '<input onchange="seleccionarCeldaEliminar();" style="cursor:pointer;" type="checkbox" id="celdaUtilizada'+resCelda.id+'" name="celdaUtilizada[]" value="'+resCelda.id+'" />'+
                        '<label title="'+detalleModulo+'1\n'+detalleModulo+'2\n'+detalleModulo+'3\n'+detalleModulo+'4\n'+detalleModulo+'5\n'+detalleModulo+'6\n'+detalleModulo+'7" style="cursor:pointer;" for="celdaUtilizada'+resCelda.id+'">'+detalleModulo+'</label></td>';
                      }else{
                        celdas = celdas + '<td id="idCeldaUtilizada'+resCelda.id+'" style="height: 50px;width:50px;text-align: center;background-color:'+resCelda.colorFondo+';color:'+resCelda.colorLetra+'">'+
                        '<input onchange="seleccionarCeldaEliminar();" style="cursor:pointer;" type="checkbox" id="celdaUtilizada'+resCelda.id+'" name="celdaUtilizada[]" value="'+resCelda.id+'" />'+
                        '<label style="cursor:pointer;" for="celdaUtilizada'+resCelda.id+'">'+listaConfiguracionBodegaFiltro[0].descripcionPasillo+'</label></td>';
                      }
                      
                    }else{
                      celdas = celdas + '<td id="" style="height: 50px;width:50px;text-align: center;background-color:'+resCelda.colorFondo+';color:'+resCelda.colorLetra+'">'+resCelda.descripcionElemento+'</td>';
                    }
                    
                  }
                   
                });
                

                filas = filas + '<tr>'+celdas+'</tr>';
              });
              $("#contenedorTablaBodega").html('<div class="table-responsive col-lg-12">'+
                  '<table id="tablaBodega" class="table">'+
                      '<tbody>'+
                        filas+
                      '</tbody>'+
                    '</table>'+
                  '</div>');

               if(listaConfiguracionBodega.length > 0){
                if(data.listaBodega.produccion == false){
                    $("#contenedorBotonProduccion").html('<button data-loading-text="Pasando a producción..." onclick="pasarBodegaProduccion();" id="btnProduccion" class="btn btn-warning btn-block">Producción</button>');
                    $("#contenedorBtnEliminar").html('<button disabled="" data-loading-text="Eliminando" onclick="eliminarElementoBodega();" id="btnEliminar" class="btn btn-danger btn-block">Eliminar</button>');
                    $("#contenedorBtnAnadir").html('<button disabled="" id="btnAnadir" data-toggle="modal" data-target="#modalAnadir" class="btn btn-success btn-block">Añadir</button>');

                }else{

                  $("input[type='checkbox']").remove();
                  $("#contenedorBotonProduccion").html('<button class="btn" style="color:green"><i class="fa fa-check"></i>Está en producción</button>');
                  $("#contenedorBtnAnadir").html('');
                  $("#contenedorBtnEliminar").html('');
                }
                
              }else{
                $("#contenedorBotonProduccion").html('');
                $("#contenedorBtnAnadir").html('<button disabled="" id="btnAnadir" data-toggle="modal" data-target="#modalAnadir" class="btn btn-success btn-block">Añadir</button>');
                $("#contenedorBtnEliminar").html('<button disabled="" data-loading-text="Eliminando" onclick="eliminarElementoBodega();" id="btnEliminar" class="btn btn-danger btn-block">Eliminar</button>');
             
              }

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


<style type="text/css">
  .pintarCeldaInicio{
    background-color:red;
    color:white;

  }
  .pintarCeldaFin{
    background-color:green;
    color:white;
  }
  .pintarCelda{
    background-color:#C5FFDB;
   
  }
  
</style>

<script type="text/javascript">
  function presentarMensaje(tipo,titulo,mensaje){
    Swal.fire(
      titulo,
      mensaje,
      tipo
    );

  }
</script>




@endsection

@section('titulo','Duna | Bodega')