<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class ElectionSlateDetail extends Model
{
 

    public $timestamps = false;

    protected $fillable = [
        'fk_election_slate', 
        'fk_position_slate', 
        'name', 
        'gender', 
        'fk_image', // <-- Cambiado de 'photo' a 'fk_image'
        'active'
    ];
}