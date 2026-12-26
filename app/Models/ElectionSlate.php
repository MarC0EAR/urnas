<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class ElectionSlate extends Model
{
    

    public $timestamps = false;

    protected $fillable = [
        'fk_urna', 
        'name', 
        'fk_image', // <-- Cambiado de 'photo' a 'fk_image'
        'active'
    ];
}