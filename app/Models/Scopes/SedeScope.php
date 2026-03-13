<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * SedeScope — Filtro global de Eloquent para restricción por sede.
 *
 * Solo restringe a usuarios con rol ASISTENTE o AGENTE:
 *   - Agrega WHERE {tabla}.sede_id = {sede del usuario}
 *
 * Para ADMINISTRADOR, SUPERVISOR y ANALISTA no agrega ningún filtro.
 *
 * Uso en modelos:
 *   protected static function booted(): void {
 *       static::addGlobalScope(new SedeScope());
 *   }
 *
 * Para deshabilitar puntualmente (ej. reportes globales):
 *   Cliente::withoutGlobalScope(SedeScope::class)->get();
 */
class SedeScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // No aplicar si no hay sesión activa (ej. seeders, consola)
        if (! auth()->check()) {
            return;
        }

        $user = auth()->user();

        // Solo Asistente y Agente tienen restricción de sede
        if ($user->tieneRestriccionDeSede() && $user->sede_id) {
            $table = $model->getTable();
            $builder->where("{$table}.sede_id", $user->sede_id);
        }
    }
}
