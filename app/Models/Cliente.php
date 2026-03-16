<?php

namespace App\Models;

use App\Models\Scopes\SedeScope;
use App\Models\Traits\RegistraUsuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{

    use HasFactory, RegistraUsuario;

    protected $table = 'clientes';

    //FALTABA ESTO:
    protected $fillable = [
        'sede_id',           // ← NUEVO: sede donde se registra
        'codigo',  // Campo agregado para código automático
        'nro_documento',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'telefono_ref',
        'direccion',
        'departamento',
        'provincia',
        'distrito',
        'ocupacion',
        'ing_mensual',
        'comentarios',
        'created_by_id',    // ← NUEVO: gestionado por Trait (no tocar en controller)
        'updated_by_id',    // ← NUEVO: gestionado por Trait
    ];

    protected $casts = [
        'ing_mensual' => 'decimal:2',
    ];

    // ── Filtro automático por sede ────────────────────────────────────────
    protected static function booted(): void
    {
        static::addGlobalScope(new SedeScope());
    }

    // ── Relaciones ────────────────────────────────────────────────────────

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    // Relación con archivos ─────────────────────────────────────────────────
    public function archivos()
    {
        return $this->hasMany(ArchivoCliente::class, 'cliente_id');
    }

    // Relación con Referencias
    public function referencias()
    {
        return $this->hasMany(ClienteReferente::class, 'cliente_id');
    }

    // Relación con Prestamos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'cliente_id');
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

}
