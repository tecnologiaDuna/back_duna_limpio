<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrecioInventariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('precio_inventarios', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idCabeceraInventario');
            $table->foreign('idCabeceraInventario')->references('id')->on('cabecera_inventarios')->onDelete('cascade');
            $table->unsignedBigInteger('idPrecioCliente');
            $table->foreign('idPrecioCliente')->references('id')->on('precio_clientes')->onDelete('cascade');
            $table->dateTime('fechaInicio',0);
            $table->dateTime('fechaFin',0)->nullable();
            $table->string('comentario',500);
            $table->boolean('estado');
            $table->boolean('eliminado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('precio_inventarios');
    }
}
