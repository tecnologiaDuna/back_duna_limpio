<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for($i=1;$i<=100;$i++){
        	$totalCaracteres = strlen($i);
        	$totalIngresar = 10 - $totalCaracteres;
        	$caracteres = "";
        	for($j=0;$j<$totalIngresar;$j++){
        		$caracteres = $caracteres."0";
        	}

        	$referencia = $caracteres.$i;
        	$nombreProducto = "Producto ".$i;

        	$objProducto = new Producto();
        	$objProducto->mi_artic = $referencia;
        	$objProducto->mi_desc = $nombreProducto;
        	$objProducto->estado = 1;
        	$objProducto->eliminado = 0;
        	$objProducto->save();
        }
    }
}
