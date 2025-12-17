@extends('layouts.layout')

@section('content')
<form method="GET" action="{{ url('resultadoImportaciones') }}">
    <ul>
        <li>
            <label>Artículo:</label>
            <input
                type="text"
                name="articulo"
                placeholder="AZ0270"
                required
                style="text-transform: uppercase"
            >
        </li>
        <br>
        <input type="submit" value="Consultar">
    </ul>
</form>
@endsection

@section('titulo','Duna | Consulta Importaciones por Artículo')
