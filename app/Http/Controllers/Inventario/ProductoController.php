<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
	public function listarProductos()
    {

	$productos = DB::connection('oracle')->table('TIARTICULOS')
        ->where('MI_ARTIC','=','RA0780')
        ->get();
       
     return response()->json($productos);
     //return view('inventario.index');
    }

}
