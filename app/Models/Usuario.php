<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Usuario extends Model
{
    use HasFactory;

    public function rolusuario():HasMany{
    	return $this->hasMany(RolUsuario::class);
    }
    public function dispositivologin():HasMany{
    	return $this->hasMany(DispositivoLogin::class);
    }
}
