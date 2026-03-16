<?php

namespace App\Models\Traits;

use App\Models\User;

/**
 * Trait RegistraUsuario
 *
 * Guarda automáticamente el usuario que CREA y MODIFICA cada registro.
 * No requiere cambios en ningún Controller.
 *
 * Campos requeridos en la tabla:
 *   created_by_id  BIGINT UNSIGNED NULL  FK→users
 *   updated_by_id  BIGINT UNSIGNED NULL  FK→users
 *
 * Uso en modelos:
 *   use App\Models\Traits\RegistraUsuario;
 *   class Cliente extends Model {
 *       use RegistraUsuario;
 *   }
 *
 * Acceso en vistas:
 *   $cliente->creadoPor->name         → nombre del usuario que creó
 *   $cliente->modificadoPor->name     → último que modificó
 *   $cliente->nombre_creado_por       → string (con fallback "Sistema")
 */
trait RegistraUsuario
{
    protected static function bootRegistraUsuario(): void
    {
        // Al CREAR: asignar ambos campos
        static::creating(function ($model) {
            if (auth()->check()) {
                $userId = auth()->id();
                if (! $model->isDirty('created_by_id')) {
                    $model->created_by_id = $userId;
                }
                if (! $model->isDirty('updated_by_id')) {
                    $model->updated_by_id = $userId;
                }
            }
        });

        // Al ACTUALIZAR: solo updated_by_id
        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by_id = auth()->id();
            }
        });
    }

    // ── Relaciones ───────────────────────────────────────────────────────

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function modificadoPor()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getNombreCreadoPorAttribute(): string
    {
        return $this->creadoPor?->name ?? 'Sistema';
    }

    public function getNombreModificadoPorAttribute(): string
    {
        return $this->modificadoPor?->name ?? 'Sistema';
    }
}
