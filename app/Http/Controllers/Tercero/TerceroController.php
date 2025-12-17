<?php

namespace App\Http\Controllers\Tercero;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\AlmacenamientoCliente;

class TerceroController extends Controller
{
	public function listarTerceros()
    {

	$terceros = DB::connection('oracle')->table('SS_CLIENTE_LP')
				->leftjoin('TCTERCEROS','SS_CLIENTE_LP.IDCLIEN','=','TCTERCEROS.TR_TERCERO')
        		->get();

    //return response()->json($terceros);
     
    return view('tercero.listaPrecios', compact('terceros'));
    }

	public function eliminarTerceros(Request $request)
    {

    $nit = $request->nit;

    $deleted = DB::connection('oracle')->table('SS_CLIENTE_LP')->where('IDCLIEN','=',$nit)->delete();

    //return response()->json($nit);
     
    return back();
    }


    public function actualizarTerceros(Request $request)
    {

    $nit = $request->nit;
    $razonSocial = $request->razonSocial;
    $formaPago = $request->formaPago;
    $listaPrecios = $request->listaPrecios;

    $cond_pago = DB::connection('oracle')->table('CRM_COND_PAGO')->get();

    return view('tercero.editarPrecios', compact('cond_pago','nit','razonSocial','formaPago','listaPrecios'));
    }

    public function updateTerceros(Request $request)
    {

    $nit = $request->nit;
    $razonSocial = $request->razonSocial;
    $formaPago = $request->formaPago;
    $listaPrecios = $request->listaPrecios;


   // return response()->json($formaPago);

  //  UPDATE "DUNA"."SS_CLIENTE_LP" SET LISTA_PRECIO = '1' WHERE ROWID = 'AAAZyZAAHAAC6kDAAB' AND ORA_ROWSCN = '587607975'

    $cond_pago = DB::connection('oracle')
				    ->table('SS_CLIENTE_LP')
				    ->where('IDCLIEN','=',$nit)
				    ->update(['LISTA_PRECIO' => $listaPrecios],['FORMA_PAGO' => $formaPago]);
     //return redirect('listarTerceros');
    }

    public function listarClientes(Request $request)
    {

        $clientes = AlmacenamientoCliente::get();
    //return response()->json($clientes);
    return view('tercero.listarClientes', compact('clientes'));

     //return redirect('listarTerceros');
    }

        public function listarClientesUpdate(Request $request)
    {
        $id = $request->id_cliente;
        $clientes = AlmacenamientoCliente::where('id','=',$id)->get();
    //return response()->json($clientes);
    return view('tercero.listarClientesUpdate', compact('clientes'));

     //return redirect('listarTerceros');
    }

    public function clientesUpdate(Request $request)
    {
        $id = $request->id;
        $nit = $request->nit;
        $razonSocial = $request->razonSocial;
        $direccion = $request->direccion;
        $telefono = $request->telefono;

    return response()->json($request);
    }
}
