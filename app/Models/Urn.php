<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Urn extends Model
{
    

    public $timestamps = false;

    protected $fillable = [
        'folio', 'fk_institution', 'fk_shift', 'groups', 
        'registration_date', 'start_date', 'start_time', 
        'election_day', 'closing_date', 'closing_time', 
        'fk_user_creation', 'fk_academic_levels', 'printer','active'
    ];
}