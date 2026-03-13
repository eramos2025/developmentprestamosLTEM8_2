<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    // Para usar laravel spatie
    //use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        //----
        'sede_id',
        'activo',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo'            => 'boolean',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    // ─── Helpers de Sede ─────────────────────────────────────────────────────

    /**
     * ¿El usuario está limitado a ver únicamente registros de su propia sede?
     * Aplica solo para ASISTENTE y AGENTE.
     */
    public function tieneRestriccionDeSede(): bool
    {
        return $this->hasAnyRole(['ASISTENTE', 'AGENTE']);
    }

    /**
     * ¿El usuario puede ver registros de todas las sedes?
     */
    public function verTodasLasSedes(): bool
    {
        return $this->hasAnyRole(['ADMINISTRADOR', 'SUPERVISOR', 'ANALISTA']);
    }

    /**
     * Nombre de la sede del usuario o "Sin sede" si no tiene asignada.
     */
    public function getNombreSedeAttribute(): string
    {
        return $this->sede?->nombre ?? 'Sin sede';
    }


}
