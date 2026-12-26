<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class Bitacora extends Model
{
    protected $table = 'bitacora';
    
    // Desactivamos updated_at porque una bitácora nunca se edita
    const UPDATED_AT = null; 

    protected $fillable = [
        'fk_user', 'fk_action', 'table_name', 'record_id', 
        'old_values', 'new_values', 'ip_address', 'user_agent'
    ];

    public static function registrarAccion($actionName, $userId = null, $tableName = null, $recordId = null, $oldValues = null, $newValues = null)
    {
        $action = DB::table('actions')->where('name', $actionName)->first();
        
        if (!$action) {
            \Illuminate\Support\Facades\Log::error("Bitácora: La acción '{$actionName}' no existe en la tabla actions.");
            if (!app()->isProduction()) {
                throw new \RuntimeException("Acción de bitácora inexistente: {$actionName}");
            }
            return;
        }

        self::create([
            'fk_user'    => $userId ?? auth()->id(),
            'fk_action'  => $action->id,
            'table_name' => $tableName,
            'record_id'  => $recordId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ]);
    }
}