<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'districts';

    protected $fillable = [
        'district',
        'address',
        'fk_municipality',
        'district_code'
    ];
}