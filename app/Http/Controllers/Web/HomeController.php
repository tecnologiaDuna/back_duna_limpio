<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(){
        return view('web.welcome');
    }

    public function prueba(){
                /*$facturas = DB::connection('oracle')
                    ->select("SELECT * FROM CRM_ASESORES");*/

                    //asi seria lo correcto ->,  lsiis eto sperfecto si vas aher join o los where

                    //bueno listo, y para hacer consultas a la base de datos de mysql tambien uso el connection() o esa base de datos queda predeterminada?
                    //connection le indicas a cual base de datos conectarse si no lo pones por dececto toma la mysql y si vas a oracle debes ubicarle
                    //cuando vas a hacer tus consultas solo busca where en laravel inner join en laravel -> listo eso ya lo he venido trabajando ya lo entiendo mejor 


                    $asesores = DB::connection('oracle')->table('CRM_ASESORES')
                    ->select("CRM_ASESORES.*")
                    ->get();
               //	return response()->json($facturas);

               	return view('admin.asesores.show', compact('asesores'));
    }
}
