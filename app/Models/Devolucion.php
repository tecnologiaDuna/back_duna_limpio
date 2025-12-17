<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    protected $table = 'devoluciones';
    protected $fillable = ['id', 'articulo', 'cantidad', 'factura', 'precio', 'zona', 'lista_precio', 'condicion_pago', 'motivo', 'estado_producto', 'notas', 'foto'];
    public $timestamps = true;
}
