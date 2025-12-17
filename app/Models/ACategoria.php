<?php

// app/Models/ACategoria.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ACategoria extends Model
{
    use HasFactory;

    protected $table = 'ACACATEGORIAS';

    protected $fillable = [
        'CATEGORIAID',
        'NOMBRECATEGORIA',
        'DESCRIPCION',
    ];

    public $timestamps = false;
}
