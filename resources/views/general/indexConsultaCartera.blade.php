@extends('layouts.layout')

@section('content')

@if(isset($mensaje))
<div class="alert alert-success">{{ $mensaje }}</div>
@endif

<form class="form-horizontal" role="form" method="GET" action="{{ route('verLista4') }}">
  @csrf
  <ul>
    <li>
      <label for="fecha">Fecha inicial:</label>&nbsp;&nbsp;&nbsp;
      <input type="date" id="fecha_inicial" name="fecha_inicial" value="" required>
    </li>
    <li>
      <label for="fecha">Fecha final:</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input type="date" id="fecha_final" name="fecha_final" value="" required>
    </li><br />
        
      <label for="submit"></b></label>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
      <input type="submit" id="enviar_datos" name="enviar_datos" value="Consultar" style="background-color: blue; color: white;">
    </ul>
</form>

@endsection

@section('titulo','Duna | Informe inventario productos')
