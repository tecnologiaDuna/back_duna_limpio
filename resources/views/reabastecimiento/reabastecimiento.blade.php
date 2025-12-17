@extends('layouts.layout')

@section('content')
<div class="container">
    <h2>Reabastecimiento</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filtro por pasillo --}}
    <form method="GET" action="{{ route('reabastecimiento.index') }}" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <label for="pasillo" class="form-label">Filtrar por Pasillo:</label>
                <select name="pasillo" id="pasillo" class="form-control" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    @foreach($pasillos as $pasillo)
                        <option value="{{ $pasillo }}" {{ request('pasillo') == $pasillo ? 'selected' : '' }}>
                            {{ 'Pasillo ' . (int) filter_var($pasillo, FILTER_SANITIZE_NUMBER_INT) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>
    

    {{-- Tabla de reabastecimiento con botón de abastecer --}}
    <table class="table mt-4">
        <thead>
            <tr>
                <th>PASILLO</th>
                <th>POSICIÓN</th>
                <th>ARTÍCULO</th>
                <th># CAJAS</th>
                <th>ESTADO</th>
                <th>USUARIO</th>
                <th>ACCIÓN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reabastecimientos as $reabastecimiento)
            <tr style="background-color: {{ $reabastecimiento->estado == 'PENDIENTE' ? '#ffcccc' : '#ccffcc' }}">
                <td>{{ $reabastecimiento->pasillo }}</td>
                <td>{{ $reabastecimiento->posicion }}</td>
                <td>{{ $reabastecimiento->articulo }}</td>
                <td>{{ $reabastecimiento->cantidad }}</td>
                <td>{{ $reabastecimiento->estado }}</td>
                <td>{{ $reabastecimiento->usuario->nombres }}</td>
                <td>
                    @if($reabastecimiento->estado == 'PENDIENTE')
                    <form action="{{ route('reabastecimiento.update', $reabastecimiento->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">Abastecer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
