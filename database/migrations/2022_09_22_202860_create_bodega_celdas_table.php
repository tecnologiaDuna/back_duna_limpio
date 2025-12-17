<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBodegaCeldasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bodega_celdas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idBodega');
            $table->foreign('idBodega')->references('id')->on('bodegas')->onDelete('cascade');
            $table->unsignedBigInteger('idBodegaFila');
            $table->foreign('idBodegaFila')->references('id')->on('bodega_filas')->onDelete('cascade');
            $table->unsignedBigInteger('idModuloInicial')->nullable();
            $table->foreign('idModuloInicial')->references('id')->on('modulos');
            $table->unsignedBigInteger('idBodegaElemento')->nullable();
            $table->foreign('idBodegaElemento')->references('id')->on('bodega_elementos');
            $table->integer('contador');
            $table->integer('fila');
            $table->integer('columna');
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
        Schema::dropIfExists('bodega_celdas');
    }
}
