<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Ruta;
use App\Models\TipoAplicacion;
use App\Models\Usuario;
use App\Models\RolUsuario;
use App\Models\RutaRol;
use App\Models\TipoMovimiento;
use App\Models\AlmacenamientoCliente;
use App\Models\Nivel;
//use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class DatosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $arrayClientes = [
            [
                'nit'=>'12345678',
                'razonSocial'=>'DUNA',
                'direccion'=>'COLOMBIA',
                'telefono'=>'321654978',
                'identificadorCliente'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'nit'=>'987654321',
                'razonSocial'=>'CLIENTE EXTERNO',
                'direccion'=>'COLOMBIA',
                'telefono'=>'85296371',
                'identificadorCliente'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ];

        AlmacenamientoCliente::insert($arrayClientes);


     

         $arrayTipoMovimiento = [
            [
                'descripcionTipoMovimiento'=>'INGRESO',
                'identificadorTipoMovimiento'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionTipoMovimiento'=>'RETIRO',
                'identificadorTipoMovimiento'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ];

        TipoMovimiento::insert($arrayTipoMovimiento);

        $arrayTipoAplicacion = [
        	[
        		'descripcionAplicacion'=>'Aplicacion de administracion web',
        		'lenguajeAplicacion'=>'Laravel',
        		'identificadorAplicacion'=>1,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        	[
        		'descripcionAplicacion'=>'Aplicación móvil',
        		'lenguajeAplicacion'=>'Ionic 6',
        		'identificadorAplicacion'=>2,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        ];

        TipoAplicacion::insert($arrayTipoAplicacion);

        $arrayRoles = [
        	[
        		'descripcionRol'=>'ADMINISTRADOR',
        		'identificadorRol'=>1,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        	[
        		'descripcionRol'=>'ASESOR',
        		'identificadorRol'=>2,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        ];

        Rol::insert($arrayRoles);


        $arrayRutas = [
        	[
        		'descripcionRuta'=>'Usuarios',
        		'icon'=>'fa fa-user',
        		'ruta'=>'usuarios',
                'orden'=>1,
        		'identificadorRuta'=>1,
        		'idTipoAplicacion'=>1,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        	[
        		'descripcionRuta'=>'Usuarios',
        		'icon'=>'fa fa-user',
        		'ruta'=>'usuarios',
                'orden'=>1,
        		'identificadorRuta'=>1,
        		'idTipoAplicacion'=>2,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
        	[
        		'descripcionRuta'=>'Roles y permisos',
        		'icon'=>'fa fa-user',
        		'ruta'=>'roles',
                'orden'=>2,
        		'identificadorRuta'=>2,
        		'idTipoAplicacion'=>1,
        		'estado'=>1,
        		'eliminado'=>0,
        		'created_at'=>now(),
                'updated_at'=>now(),
        	],
            [
                'descripcionRuta'=>'Roles y permisos',
                'icon'=>'fa fa-user',
                'ruta'=>'roles',
                'orden'=>2,
                'identificadorRuta'=>2,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Bodegas',
                'icon'=>'fa fa-user',
                'ruta'=>'bodegas',
                'orden'=>3,
                'identificadorRuta'=>3,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Bodegas',
                'icon'=>'fa fa-user',
                'ruta'=>'bodegas',
                'orden'=>3,
                'identificadorRuta'=>3,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Inventario Duna',
                'icon'=>'fa fa-user',
                'ruta'=>'inventarioduna',
                'orden'=>4,
                'identificadorRuta'=>4,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Inventario Duna',
                'icon'=>'fa fa-user',
                'ruta'=>'inventarioduna',
                'orden'=>4,
                'identificadorRuta'=>4,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
             [
                'descripcionRuta'=>'Inventario Terceros',
                'icon'=>'fa fa-user',
                'ruta'=>'inventarioterceros',
                'orden'=>5,
                'identificadorRuta'=>5,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Inventario Terceros',
                'icon'=>'fa fa-user',
                'ruta'=>'inventarioterceros',
                'orden'=>5,
                'identificadorRuta'=>5,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Retiro inventario',
                'icon'=>'fa fa-user',
                'ruta'=>'retiroinventario',
                'orden'=>6,
                'identificadorRuta'=>6,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Retiro inventario',
                'icon'=>'fa fa-user',
                'ruta'=>'retiroinventario',
                'orden'=>6,
                'identificadorRuta'=>6,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
             [
                'descripcionRuta'=>'Movimientos inventario',
                'icon'=>'fa fa-user',
                'ruta'=>'movimientos',
                'orden'=>7,
                'identificadorRuta'=>7,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Movimientos inventario',
                'icon'=>'fa fa-user',
                'ruta'=>'movimientos',
                'orden'=>7,
                'identificadorRuta'=>7,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Existencias',
                'icon'=>'fa fa-user',
                'ruta'=>'existencias',
                'orden'=>8,
                'identificadorRuta'=>8,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Existencias',
                'icon'=>'fa fa-user',
                'ruta'=>'existencias',
                'orden'=>8,
                'identificadorRuta'=>8,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Clientes',
                'icon'=>'fa fa-user',
                'ruta'=>'clientes',
                'orden'=>9,
                'identificadorRuta'=>9,
                'idTipoAplicacion'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'descripcionRuta'=>'Clientes',
                'icon'=>'fa fa-user',
                'ruta'=>'clientes',
                'orden'=>9,
                'identificadorRuta'=>9,
                'idTipoAplicacion'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ];

        Ruta::insert($arrayRutas);
        $listaRutas = Ruta::where('idTipoAplicacion','=',1)->get();
        foreach ($listaRutas as $value){
            $id = $value->id;
            $objRutaRol = new RutaRol();
            $objRutaRol->idRol = 1;
            $objRutaRol->idRuta = $id;
            $objRutaRol->estado = 1;
            $objRutaRol->eliminado = 0;
            $objRutaRol->save();
        }



      //  $claveEncriptada =  Crypt::encryptString('12345678');
        $fechaActual = date('Ymdhis');
        $nombreUsuario = $fechaActual.$this->generaraleatorio(6);
        $claveEncriptada = Hash::make('12345678');
        $objUsuario = new Usuario();
        $objUsuario->nombres = "Usuario 1";
        $objUsuario->correo = "usuario1@duna.com";
        $objUsuario->usuario = "usuario1@duna.com";
        $objUsuario->nombreUsuario = $nombreUsuario;
        $objUsuario->telefono = "1234567890";
        $objUsuario->cod_recibo = "";
        $objUsuario->cod_asesor = "";
        $objUsuario->clave = $claveEncriptada;
        $objUsuario->rutaFoto = "";
        $objUsuario->estado = 1;
        $objUsuario->eliminado = 0;
        $objUsuario->save();


        $objRolUsuario = new RolUsuario();
        $objRolUsuario->idRol = 1;
        $objRolUsuario->idUsuario = 1;
        $objRolUsuario->estado = 1;
        $objRolUsuario->eliminado = 0;
        $objRolUsuario->save();

        $objRolUsuario = new RolUsuario();
        $objRolUsuario->idRol = 2;
        $objRolUsuario->idUsuario = 1;
        $objRolUsuario->estado = 1;
        $objRolUsuario->eliminado = 0;
        $objRolUsuario->save();



    }

    public function generaraleatorio($length) {
        $characters = '0123456789ABCDEF';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    } 
    public function generaraleatorionumerico($length) {
        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    } 
}
