<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasillo;
use App\Models\Modulo;
use App\Models\Bloque;
use App\Models\Nivel;
use App\Models\BodegaElemento;
use App\Models\AlmacenamientoCliente;
use App\Models\PrecioCliente;
class ConfiguracionBodegaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $arrayBodegaElemento = [
            [
                'descripcionElemento'=>'Pasillo',
                'colorFondo'=>'#CDFDFF',
                'colorLetra'=>'#000000',
                'identificadorElemento'=>1,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'descripcionElemento'=>'Bloque',
                'colorFondo'=>'#FDCFA1',
                'colorLetra'=>'#000000',
                'identificadorElemento'=>2,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            /*[
                'descripcionElemento'=>'Módulo',
                'colorFondo'=>'#FF8B00',
                'colorLetra'=>'#FFFFFF',
                'identificadorElemento'=>3,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'descripcionElemento'=>'Nivel',
                'colorFondo'=>'#FF8B00',
                'colorLetra'=>'#FFFFFF',
                'identificadorElemento'=>4,
                'estado'=>1,
                'eliminado'=>0,
                'created_at'=>now(),
                'updated_at'=>now()
            ]*/
        ];

        BodegaElemento::insert($arrayBodegaElemento);

        for($i=1;$i<=10;$i++){
        	$objPasillo = new Pasillo();
        	$objPasillo->descripcionPasillo = "Pasillo ".$i;
        	$objPasillo->numeroPasillo = $i;
        	$objPasillo->estado = 1;
        	$objPasillo->eliminado = 0;
        	$objPasillo->save();
        }
        $arrayBloques = [
        	['descripcionBloque'=>'BLOQUE A','letraBloque'=>'A','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionBloque'=>'BLOQUE B','letraBloque'=>'B','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
            ['descripcionBloque'=>'BLOQUE C','letraBloque'=>'C','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()]
        ];
        Bloque::insert($arrayBloques);
         $arrayModulos = [
        	['descripcionModulo'=>'MODULO A','letraModulo'=>'A','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO B','letraModulo'=>'B','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO C','letraModulo'=>'C','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO D','letraModulo'=>'D','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO E','letraModulo'=>'E','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO F','letraModulo'=>'F','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO G','letraModulo'=>'G','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO H','letraModulo'=>'H','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO I','letraModulo'=>'I','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO J','letraModulo'=>'J','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO K','letraModulo'=>'K','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO L','letraModulo'=>'L','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO M','letraModulo'=>'M','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO N','letraModulo'=>'N','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
            ['descripcionModulo'=>'MODULO Ñ','letraModulo'=>'Ñ','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO O','letraModulo'=>'O','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO P','letraModulo'=>'P','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO Q','letraModulo'=>'Q','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO R','letraModulo'=>'R','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO S','letraModulo'=>'S','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO T','letraModulo'=>'T','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO U','letraModulo'=>'U','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO V','letraModulo'=>'V','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO W','letraModulo'=>'W','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO X','letraModulo'=>'X','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO Y','letraModulo'=>'Y','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],
        	['descripcionModulo'=>'MODULO Z','letraModulo'=>'Z','estado'=>1,'eliminado'=>0,'created_at'=>now(),'updated_at'=>now()],

        ];
      	Modulo::insert($arrayModulos);

      	for($i=1;$i<=7;$i++){
        	$objNivel = new Nivel();
        	$objNivel->descripcionNivel = "Nivel ".$i;
        	$objNivel->numeroNivel = $i;
        	$objNivel->estado = 1;
        	$objNivel->eliminado = 0;
        	$objNivel->save();
        }
        $listaNiveles = Nivel::where('estado','=',1)
        ->where('eliminado','=',0)
        ->get();

        $listaClientes = AlmacenamientoCliente::get();


        foreach ($listaClientes as $keyCliente => $valueCliente) {
            foreach ($listaNiveles as $keyNivel => $valueNivel) {
                $precioTarifa = 0;
                if($valueCliente->id == 2){
                    if($valueNivel->id == 7){
                        $precioTarifa = 1400;
                    }else{
                        $precioTarifa = 1200;
                    }
                    
                }


                $objPrecioCliente = new PrecioCliente();
                $objPrecioCliente->idCliente = $valueCliente->id;
                $objPrecioCliente->idNivel = $valueNivel->id;
                $objPrecioCliente->precioTarifa = $precioTarifa;
                $objPrecioCliente->comentario = "";
                $objPrecioCliente->estado = 1;
                $objPrecioCliente->eliminado = 0;
                $objPrecioCliente->save();


            }
        }
       
         
    }
}
