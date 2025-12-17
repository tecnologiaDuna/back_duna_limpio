<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reabastecimiento extends Model
{
    use HasFactory;

    protected $table = 'reabastecimiento';

    protected $fillable = [
        'pasillo',
        'posicion',
        'articulo',
        'cantidad',
        'estado',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
