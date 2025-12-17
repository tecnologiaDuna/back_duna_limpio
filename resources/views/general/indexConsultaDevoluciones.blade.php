<!Crear formulario (ccsfr) colocar fecha inicial(date), fecha final(date), nit (int)
//Formulario va a pedir una ruta de consulta (Llevar a la ruta que lleva al controller consulta ya creada)>


 @extends('layouts.layout')

 @section('content')



  <form class="form-horizontal" role="form" method="GET" action="{{ url('consultaFacturaDevoluciones')}}" enctype="multipart/form-data">
        {{ csrf_field() }}  
 <ul>
  <li>
    <label for="doc">Número doc:</label>&nbsp&nbsp&nbsp
    <input type="text" id="numero_doc" name="numero_doc" required>
  </li>
  <li>
    <label for="fecha">Fecha inicial:</label>&nbsp;&nbsp;&nbsp;
    <input type="date" id="fecha_inicial" name="fecha_inicial" value="2021-01-01" required>
  </li>
  <li>
    <label for="fecha">Fecha final:</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="date" id="fecha_final" name="fecha_final" value="2022-12-31" required>
  </li><br />
      
    <label for="submit"></b></label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
    <input type="submit" id="enviar_datos" name="enviar_datos">
  
 </ul>
</form>


@endsection

@section('titulo','Duna | Informe devoluciones')