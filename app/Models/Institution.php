<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Institution extends Model
{
    use HasFactory;
    
    public $timestamps = false;

    protected $fillable = [
        'name',
        'address',
        'fk_municipality',
        'fk_image', // <-- Cambiado de 'shield' a 'fk_image'
        'active',
    ];

    public function municipality() {
        return $this->belongsTo(Municipality::class, 'fk_municipality', 'id');
    }
}