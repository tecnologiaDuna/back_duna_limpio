 @extends('layouts.layout')

 @section('content')



  <form class="form-horizontal" role="form" method="GET" action="{{ url('consultaInfoClientes')}}" enctype="multipart/form-data">
        {{ csrf_field() }}  
 <ul>
  <li>
    <label for="doc">Número de Documento / NIT:</label>&nbsp&nbsp&nbsp
    <input type="text" id="numero_doc" name="numero_doc" required>
  </li>
  
      
    <label for="submit"></b></label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
    <input type="submit" id="enviar_datos" name="enviar_datos">
  
 </ul>
</form>

@endsection

@section('titulo','Duna | Informe Informacion Clientes')