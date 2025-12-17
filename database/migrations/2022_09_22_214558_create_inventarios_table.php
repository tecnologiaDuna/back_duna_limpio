<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventarios', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idCabeceraInventario')->nullable();
            $table->foreign('idCabeceraInventario')->references('id')->on('cabecera_inventarios')->onDelete('cascade');
            $table->unsignedBigInteger('idConfiguracionBodega');
            $table->foreign('idConfiguracionBodega')->references('id')->on('configuracion_bodegas')->onDelete('cascade');
            $table->unsignedBigInteger('idCliente');
            $table->foreign('idCliente')->references('id')->on('almacenamiento_clientes')->onDelete('cascade');
            $table->string('referenciaProducto',100);
            $table->string('descripcionProducto',500);
            $table->string('comentario',500);
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')->references('id')->on('usuarios');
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
        Schema::dropIfExists('inventarios');
    }
}
