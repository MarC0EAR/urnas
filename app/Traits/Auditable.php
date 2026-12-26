<?php

namespace App\Traits;

use App\Models\Bitacora;

trait Auditable
{
    protected static function bootAuditable()
    {
        // Intercepta cuando se CREA un registro
        static::created(function ($model) {
            Bitacora::registrarAccion('CREACION', auth()->id(), $model->getTable(), $model->id, null, $model->toArray());
        });

        // Intercepta cuando se ACTUALIZA un registro
        static::updated(function ($model) {
            $cambios = $model->getChanges();
            $originales = array_intersect_key($model->getOriginal(), $cambios);
            
            Bitacora::registrarAccion('ACTUALIZACION', auth()->id(), $model->getTable(), $model->id, $originales, $cambios);
        });

        // Intercepta cuando se ELIMINA un registro
        static::deleted(function ($model) {
            Bitacora::registrarAccion('BORRADO', auth()->id(), $model->getTable(), $model->id, $model->toArray(), null);
        });
    }
}