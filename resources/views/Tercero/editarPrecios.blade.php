 @extends('layouts.layout')

 @section('content')


    <form class="form-horizontal" role="form" method="GET" action="{{ url('updateTerceros')}}" enctype="multipart/form-data">
        {{ csrf_field() }}  

        <div class="form-group">
            <label for="message" class="col-sm-2 control-label">NIT</label>
            <div class="col-sm-10">
                <input type="text" input rows="2" class="form-control" name="nit"  id="nit" value="{{$nit}}" readonly required>
            </div>
        </div>

        <div class="form-group">
            <label for="message" class="col-sm-3 control-label">RAZÓN SOCIAL</label>
            <div class="col-sm-10">
                <input type="text" step="any" rows="2" class="form-control" name="razonSocial"  id="razonSocial" value="{{$razonSocial}}" readonly placeholder="Agregar Decripción" required>
            </div>
        </div>

        <div class="form-group">
            <label for="message" class="col-sm-3 control-label">FROMA DE PAGO</label>
            <div class="col-sm-10">
                <select name="formaPago"  id="formaPago"> 
                    <option value="{{$formaPago}}" selected>{{$formaPago}}</option> 
                    @foreach($cond_pago as $cond)
                    <option value="{{$cond->cod}}">{{$cond->cod}}</option> 
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="message" class="col-sm-3 control-label">LISTA PRECIOS</label>
            <div class="col-sm-10">
                <select name="listaPrecios"  id="listaPrecios"> 
                    <option value="{{$listaPrecios}}" selected>{{$listaPrecios}}</option> 
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                </select>
            </div>
        </div>

        <div class="form-group">
            <div class="col-sm-10">
                <input id="submit" name="submit" type="submit" value="ACTUALIZAR INFORMACIÓN" class="btn btn-primary">
            </div>
        </div>
    </form>




        <div class="card-body">
            <h4>TABLA TABLA DE REF COND_PAGO</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>COD</th>
                        <th>DIAS</th>
                        <th>DESCUENTO</th>
                        <th>DESCRIPCION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cond_pago as $cond)
                    <tr>
                        <td>{{$cond->cod}}</td>
                        <td>{{$cond->dias}}</td>
                        <td>{{$cond->descuento}}</td>
                        <td>{{$cond->descripcion}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

@endsection

@section('titulo','Duna | Listas precios')