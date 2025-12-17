<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class RolUsuario extends Model
{
    use HasFactory;


    public function rol():BelongsTo{
    	return $this->belongsTo(Rol::class);
    }

    public function usuario():BelongsTo{
    	return $this->belongsTo(Usuario::class);
    }
}
