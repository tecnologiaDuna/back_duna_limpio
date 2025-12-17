<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrecioClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('precio_clientes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idCliente');
            $table->foreign('idCliente')->references('id')->on('almacenamiento_clientes')->onDelete('cascade');
            $table->unsignedBigInteger('idNivel');
            $table->foreign('idNivel')->references('id')->on('nivels')->onDelete('cascade');
            $table->decimal('precioTarifa',18);
            $table->string('comentario',100);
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
        Schema::dropIfExists('precio_clientes');
    }
}
