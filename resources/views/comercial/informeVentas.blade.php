 @extends('layouts.layout')

 @section('content')

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>periodo</th>
                        <th>vendedor</th>
                        <th>valor</th>
                        <th>venta</th>
                        <th>cumplimiento</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($presupuestos as $presupuesto)
                    <tr>
                        <td>{{substr($presupuesto->periodo,0,10)}}</td>
                        <td>{{$presupuesto->codvendedor}}</td>
                        <td>{{number_format($presupuesto->valor)}}</td>
                        <td>{{number_format($presupuesto->venta)}}</td>
                    @if($presupuesto->venta > 0 && $presupuesto->valor > 0)
                        <td>{{round((($presupuesto->venta/$presupuesto->valor)*100),2)}}</td>
                    @else
                        <td>1</td>
                    @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

@endsection

@section('titulo','Duna | Informe comercial por periodo')