<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('existencias', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idTipoMovimiento');
            $table->foreign('idTipoMovimiento')->references('id')->on('tipo_movimientos')->onDelete('cascade');
            $table->unsignedBigInteger('idInventario');
            $table->foreign('idInventario')->references('id')->on('inventarios')->onDelete('cascade');

            
            $table->integer('cajas');
            $table->integer('unidades');
            $table->integer('totalUnidades');
            $table->dateTime('fechaMovimiento',0);
            $table->dateTime('fechaRetiro',0)->nullable();
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')->references('id')->on('usuarios');
            $table->unsignedBigInteger('idUsuarioRetiro')->nullable();
            $table->foreign('idUsuarioRetiro')->references('id')->on('usuarios');
            $table->string('codigoImportacion',100);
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
        Schema::dropIfExists('existencias');
    }
}
