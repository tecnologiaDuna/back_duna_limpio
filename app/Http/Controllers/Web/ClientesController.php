<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nivel;
use App\Models\AlmacenamientoCliente;
use App\Models\PrecioCliente;
use Illuminate\Support\Facades\DB;

class ClientesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listaNiveles = Nivel::where('eliminado','=',0)
        ->where('estado','=',1)
        ->orderBy('numeroNivel')
        ->get();
       $arrayRetorno = [
            'listaNiveles'=>$listaNiveles,
        ];
        return view('web.clientes.clientes')->with('arrayRetorno',$arrayRetorno);
    }

    public function obtenerclientes(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $listaClientes = AlmacenamientoCliente::where('eliminado','=',0)
            ->orderBy('id','desc')
            ->get();

            $listaPrecioCliente = PrecioCliente::join('nivels','precio_clientes.idNivel','nivels.id')
            ->select('precio_clientes.*','nivels.descripcionNivel')
            ->where('precio_clientes.estado','=',1)
            ->where('precio_clientes.eliminado','=',0)
            ->orderBy('nivels.numeroNivel','desc')
            ->get();

            $mensaje = "";
            $validar = true;
            return response()->json([
                'listaClientes'=>$listaClientes,
                'listaPrecioCliente'=>$listaPrecioCliente,
                'mensaje'=>$mensaje,
                'validar'=>$validar
            ]);
        } catch (\Exception $e) {
            $mensaje = $e->getMessage();
        }

        return response()->json([
            'mensaje'=>$mensaje,
            'validar'=>$validar
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $mensaje = "Error interno de la aplicación";
        $validar = false;
        try {
            $result = DB::transaction(function() use($request,$mensaje,$validar) {
                $nit = trim($request->nit);
                $razonSocial = $request->razonSocial;
                $direccion = $request->direccion;
                $telefono = $request->telefono;
                $arrayPrecioCliente = $request->arrayPrecioCliente;


                $listaCliente = AlmacenamientoCliente::where('nit','=',$nit)
                ->where('eliminado','=',0)
                ->first();
                if($listaCliente != null){
                    $mensaje = "Ya existe un cliente con el nit: ".$listaCliente->nit;
                }else{
                    $objCliente = new AlmacenamientoCliente();
                    $objCliente->nit = $nit;
                    $objCliente->razonSocial = trim(mb_strtoupper($razonSocial));
                    $objCliente->direccion = trim(mb_strtoupper($direccion));
                    $objCliente->telefono = $telefono;
                    $objCliente->identificadorCliente = 2;
                    $objCliente->estado = 1;
                    $objCliente->eliminado = 0;
                    $objCliente->save();
                    $idCliente = $objCliente->id;
                    $arrayPrecioClienteInsert = [];
                    foreach($arrayPrecioCliente as $key=>$value){

                        $idNivel = $value['id'];
                        $precioTarifa = $value['precioNivel'];
                        $obj = [
                            'idCliente' =>$idCliente,
                            'idNivel'=>$idNivel,
                            'precioTarifa'=>$precioTarifa,
                            'comentario'=>"",
                            'estado'=>1,
                            'eliminado'=>0,
                            'created_at'=>now(),
                            'updated_at'=>now(),
                        ];
                        array_push($arrayPrecioClienteInsert, $obj);
                    }
                    PrecioCliente::insert($arrayPrecioClienteInsert);
                    $mensaje = "Cliente guardado exitosamente";
                    $validar = true;
                }
                $arrayRetorno = [
                    'mensaje' =>$mensaje,
                    'validar'=>$validar,
                ];
                return $arrayRetorno;
            });

            $mensaje = $result;
            return response()->json($result);
        } catch (\Exception $e) {
            $mensaje = $e->getMessage();
        }

        return response()->json([
            'mensaje'=>$mensaje,
            'validar'=>$validar
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
