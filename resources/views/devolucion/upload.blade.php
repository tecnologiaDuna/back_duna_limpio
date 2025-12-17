@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Importar Devoluciones</div>

                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                    @endif

                    <!-- Formulario para cargar el archivo Excel -->
                    <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Seleccionar archivo:</label>
                            <input type="file" name="file" id="file" class="form-control-file" required>
                        </div>
                        <button class="btn btn-primary" type="submit">Cargar Archivo</button>
                    </form>

                    @if (isset($data))
                    <hr>
                    <h2>Datos del archivo Excel:</h2>
                    <!-- Formulario para guardar los datos en la base de datos -->
                    <form action="{{ route('store') }}" method="POST">
                        @csrf
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Número de Devolución</th>
                                    <th>NIT</th>
                                    <th>Razón Social</th>
                                    <th>Ciudad</th>
                                    <th>Dirección</th>
                                    <th>Artículo</th>
                                    <th>Nombre del Artículo</th>
                                    <th>Cantidad</th>
                                    <th>Factura</th>
                                    <th>Precio</th>
                                    <th>Zona</th>
                                    <th>Lista de Precio</th>
                                    <th>Condición de Pago</th>
                                    <th>Motivo</th>
                                    <th>Estado del Producto</th>
                                    <th>Total</th>
                                    <th>Notas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                <tr>
                                    <td>
                                        {{ $row['id'] }}
                                        <input type="hidden" name="id[]" value="{{ $row['id'] }}">
                                    </td>
                                    <td>
                                        {{ $row['numero_devolucion'] }}
                                        <input type="hidden" name="numero_devolucion[]" value="{{ $row['numero_devolucion'] }}">
                                    </td>
                                    <td>
                                        {{ $row['nit'] }}
                                        <input type="hidden" name="nit[]" value="{{ $row['nit'] }}">
                                    </td>
                                    <td>
                                        {{ $row['razon_social'] }}
                                        <input type="hidden" name="razon_social[]" value="{{ $row['razon_social'] }}">
                                    </td>
                                    <td>
                                        {{ $row['ciudad'] }}
                                        <input type="hidden" name="ciudad[]" value="{{ $row['ciudad'] }}">
                                    </td>
                                    <td>
                                        {{ $row['direccion'] }}
                                        <input type="hidden" name="direccion[]" value="{{ $row['direccion'] }}">
                                    </td>
                                    <td>
                                        {{ $row['articulo'] }}
                                        <input type="hidden" name="articulo[]" value="{{ $row['articulo'] }}">
                                    </td>
                                    <td>
                                        {{ $row['nombre_articulo'] }}
                                        <input type="hidden" name="nombre_articulo[]" value="{{ $row['nombre_articulo'] }}">
                                    </td>
                                    <td>
                                        {{ $row['cantidad'] }}
                                        <input type="hidden" name="cantidad[]" value="{{ $row['cantidad'] }}">
                                    </td>
                                    <td>
                                        {{ $row['factura'] }}
                                        <input type="hidden" name="factura[]" value="{{ $row['factura'] }}">
                                    </td>
                                    <td>
                                        {{ $row['precio'] }}
                                        <input type="hidden" name="precio[]" value="{{ $row['precio'] }}">
                                    </td>
                                    <td>
                                        {{ $row['zona'] }}
                                        <input type="hidden" name="zona[]" value="{{ $row['zona'] }}">
                                    </td>
                                    <td>
                                        {{ $row['lista_precio'] }}
                                        <input type="hidden" name="lista_precio[]" value="{{ $row['lista_precio'] }}">
                                    </td>
                                    <td>
                                        {{ $row['condicion_pago'] }}
                                        <input type="hidden" name="condicion_pago[]" value="{{ $row['condicion_pago'] }}">
                                    </td>
                                    <td>
                                        {{ $row['motivo'] }}
                                        <input type="hidden" name="motivo[]" value="{{ $row['motivo'] }}">
                                    </td>
                                    <td>
                                        {{ $row['estado_producto'] }}
                                        <input type="hidden" name="estado_producto[]" value="{{ $row['estado_producto'] }}">
                                    </td>
                                    <td>
                                        {{ $row['total'] }}
                                        <input type="hidden" name="total[]" value="{{ $row['total'] }}">
                                    </td>
                                    <td>
                                        {{ $row['notas'] }}
                                        <input type="hidden" name="notas[]" value="{{ $row['notas'] }}">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button class="btn btn-success" type="submit">Guardar en la Base de Datos</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
