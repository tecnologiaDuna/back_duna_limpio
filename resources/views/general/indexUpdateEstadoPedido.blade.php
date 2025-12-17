@extends('layouts.layout')

@section('content')

@if(isset($mensaje))
<div class="alert alert-success">{{ $mensaje }}</div>
@endif

<form class="form-horizontal" role="form" method="POST" action="{{ route('indexUpdateEstadoPedido') }}">
    @csrf
    <ul>
      <label for="doc">NÚMERO PDC:</label>&nbsp;&nbsp;&nbsp;
      <input type="text" id="numero_doc" name="numero_doc" required>
      <br><br>
      <label for="submit"></b></label>
      <button type="submit" id="enviar_datos" name="enviar_datos" class="btn btn-primary">Actualizar estado</button>
    </ul>
</form>

@endsection

@section('titulo','Duna | Actualización estado pedido')
