<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfiguracionBodegasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('configuracion_bodegas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idBodega');
            $table->foreign('idBodega')->references('id')->on('bodegas')->onDelete('cascade');
            $table->unsignedBigInteger('idBodegaCelda');
            $table->foreign('idBodegaCelda')->references('id')->on('bodega_celdas')->onDelete('cascade');
            $table->unsignedBigInteger('idPasillo')->nullable();
            $table->foreign('idPasillo')->references('id')->on('pasillos');
            $table->unsignedBigInteger('idBloque')->nullable();
            $table->foreign('idBloque')->references('id')->on('bloques');
            $table->unsignedBigInteger('idModulo')->nullable();
            $table->foreign('idModulo')->references('id')->on('modulos');
            $table->unsignedBigInteger('idNivel')->nullable();
            $table->foreign('idNivel')->references('id')->on('nivels');
            $table->string('ubicacionMatriz',50);
            $table->string('codigo',50);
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
        Schema::dropIfExists('configuracion_bodegas');
    }
}
