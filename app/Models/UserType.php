<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    // Le decimos a Laravel el nombre exacto de tu tabla
    protected $table = 'users_type';

    // (Opcional) Si tu tabla users_type no tiene las columnas created_at y updated_at, agrega esto:
    public $timestamps = false;
}